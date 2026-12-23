# AL-AR04-456 — Chemical Reaction Mechanisms, Kinetics & Molecular Transformation

**Architecture family:** AL-AR04 Unified Cognitive Architecture  
**Status:** Specification L1 — proposal for review; not an implementation claim  
**Branch:** `al-ar04-456-chemical-reaction-mechanisms-kinetics`  
**Dependency:** AL-455 (PR #219), based on AL-454  
**Owner:** Unified Cognitive Identity (AL-073), through a bounded chemical-reaction reasoning capability

## 1. Purpose

Specify how the single IThink mind understands chemical change from molecular structure to reaction networks and observable process outcomes. It must distinguish a balanced overall reaction from an elementary event, a proposed step sequence and an evidence-supported mechanism. It must represent atoms, bonds, electron redistribution, intermediates, transition-state hypotheses, reaction pathways, kinetics, catalysis, solvent effects, selectivity, isotope effects, photochemistry, surfaces and process-scale consequences.

A reaction mechanism is not merely a plausible arrow-pushing story. IUPAC defines it as a detailed account of intermediates, transition states and products that must be consistent with stoichiometry, rate law and other experimental observations; alternative mechanisms can remain compatible with incomplete evidence. [Research 44]

## 2. Architectural ownership

AL-456 is a capability of the one unified cognitive identity, not a second chemistry agent, independent chemical World Model, reaction database or competing canonical entity store.

- AL-073: one continuing cognitive identity.
- AL-423: sole canonical World Model and physical-state owner.
- AL-451: substance/material identity, composition, phases, microstructure and macroscopic transformations.
- AL-452: energy/thermodynamic accounting, heat/work and open-system balances.
- AL-453: electromagnetic fields and field interactions.
- AL-454: optical propagation, photon transport and optical measurement.
- AL-455: atomic/molecular quantum states, electronic structure, bonding and excited states.
- AL-429: scientific experiment design and evidence synthesis.
- AL-442: formal inference and derivations.
- AL-443: belief revision and dependency invalidation.
- AL-413: durable knowledge governance.
- AL-421: claim quality, evidence and calibration.
- AL-417: real-world action authorization.
- AL-448: predictive simulation and counterfactual reasoning.
- AL-449: spatial-temporal representation.
- AL-450: mechanics and physical interaction.

AL-456 owns reaction-network representations, mechanism hypotheses, kinetic consistency checks and reaction-specific evidence integration. It does not own the canonical identity of substances, molecular quantum structure, thermodynamic state, laboratory authorization or process control.

## 3. Essential distinctions

### 3.1 Overall equation, sequence and mechanism

A net equation states stoichiometric conversion. A reaction sequence lists proposed steps. A mechanism describes molecular events and relevant states, supported by evidence. An elementary reaction is modeled as a single step without required intermediates; its molecularity belongs to that elementary step, not to the overall reaction.

### 3.2 Intermediate and transition state

An intermediate is a species or state occupying a local basin and potentially having a finite lifetime. A transition state is a model of the dividing region along an elementary reaction path, not an isolable stable intermediate. A computed saddle point must be connected to the appropriate reactant and product regions and interpreted within its electronic-structure and environmental model.

### 3.3 Thermodynamics and kinetics

Thermodynamic favorability does not determine reaction rate. Arrhenius activation energy is an empirical temperature-dependence parameter; activation enthalpy and Gibbs energy belong to transition-state-theory formulations and are not interchangeable. Rate laws are empirical/derived relations under specified conditions; reaction orders are not generally read directly from the overall stoichiometric equation.

### 3.4 Mechanistic evidence

A single observation rarely uniquely identifies a mechanism. Rate law, product distribution, stereochemistry, isotope effects, transient spectra, trapping evidence and perturbation response constrain different aspects. The architecture preserves multiple candidate mechanisms until evidence discriminates them.

## 4. Representation contract

Every reaction model declares:
1. system boundary, phases, medium and conditions;
2. species identities, charges, isotopes and spin states;
3. atom mapping and stoichiometric coefficients;
4. candidate elementary steps and reaction network;
5. intermediates, transition-state hypotheses and electronic surfaces;
6. rate expressions, units, standard states and fitted domains;
7. kinetic/thermodynamic model assumptions and reactor boundary conditions;
8. evidence provenance, uncertainty, alternative mechanisms and falsification tests;
9. model fidelity, applicability limits and safety/authorization boundary.

Measured, calculated, inferred, assumed, fitted, literature-reference and simulated values remain distinct. A mechanism candidate cannot be promoted merely because it produces an attractive diagram or one matching data point.

## 5. Reaction network and kinetics

Represent species as nodes and elementary transformations as directed, condition-dependent edges. Preserve stoichiometric matrix, atom/charge conservation, reversibility, kinetic expressions, catalyst participation, branching, parallel pathways and network state. Rate-law fits preserve units, concentration/activity convention, temperature, pressure and valid domain.

Kinetic models may be deterministic, stochastic or spatially resolved. Selection depends on population scale, mixing, fluctuations, diffusion and available evidence. Reactor models preserve residence time, flow, heat/mass transfer and open-system boundary conditions. No one kinetic formalism is universally adequate.

## 6. Mechanistic families and environments

Support acid-base/proton transfer, substitution, addition, elimination, rearrangement, redox, radical, pericyclic, photochemical, coordination, enzymatic, homogeneous, heterogeneous and surface-mediated pathways. These are overlapping descriptive families, not mutually exclusive ontological bins.

Solvent, pH, ionic strength, activities, temperature, pressure, surface coverage, catalyst state, light spectrum and mass-transfer regime can change the dominant pathway. Conditions must travel with the claim.

## 7. Evidence, uncertainty and falsification

A candidate mechanism should predict observable consequences. Tests may include rate-order changes, isotope effects, product ratios, stereochemical outcomes, transient intermediates, spectroscopic signatures, catalyst resting states or response to controlled perturbation. Preserve confounders and detection limits.

Mechanism inference is an identifiability problem: distinct pathways can produce similar outputs. The system must state which features are constrained, which remain underdetermined, and what new observation would discriminate alternatives. Negative evidence is meaningful only relative to a validated detection model and sensitivity.

## 8. Safety and action boundary

This specification is for conceptual reasoning, evidence organization and model validation. It is not a laboratory synthesis protocol, operational chemical procedure or authorization to perform experiments. Chemical handling, reaction execution, heating, pressurization, irradiation, catalytic process changes and industrial interventions require AL-417 authorization, qualified domain review and applicable institutional controls.

## 9. Algorithms

### AL456.01 — Declare reaction system and boundary

Identify reactants, products, solvent or medium, phase, temperature, pressure, concentration/activity conventions, interfaces, irradiation or fields, and open/closed-system boundary. Preserve sample identity, composition, purity and environmental conditions.

### AL456.02 — Normalize species identity and chemical state

Resolve molecular/ionic identity, isotopic composition, charge, spin state, protonation, tautomerism, conformer and relevant coordination state. Preserve ambiguous identity and competing species assignments.

### AL456.03 — Represent reaction equation and stoichiometric constraints

Represent species with signed stoichiometric coefficients, phases, charge and atom inventories. Verify elemental and charge balance while distinguishing net reaction from proposed elementary steps.

### AL456.04 — Separate overall reaction, reaction sequence and mechanism

Classify the net stoichiometric transformation, proposed ordered step sequence and evidence-supported molecular mechanism as different knowledge objects. Never label an unverified sequence a demonstrated mechanism.

### AL456.05 — Identify elementary-step candidates

Generate candidate elementary transformations with reactants, products, molecularity, atom mapping, charge/spin constraints and candidate transition structures. Do not infer elementary status from a balanced overall equation.

### AL456.06 — Track atoms and bonds across reaction events

Maintain atom correspondence and bond-order/connectivity changes between states. Preserve uncertainty in atom mapping, resonance representation, delocalization and concerted versus stepwise alternatives.

### AL456.07 — Represent electron redistribution and formal charge

Track electron-pair movement, formal charge, oxidation-state changes and spin where appropriate. Distinguish bookkeeping conventions from directly observed electron trajectories.

### AL456.08 — Classify reaction families and transformation patterns

Classify candidate transformations such as substitution, addition, elimination, rearrangement, redox, acid-base, radical, pericyclic, photochemical, coordination and surface-mediated pathways, allowing overlapping classifications.

### AL456.09 — Generate intermediate species hypotheses

Propose chemically coherent intermediate candidates with composition, structure, charge, spin, energy range, lifetime and evidence status. Preserve transient, short-lived, surface-bound and solvent-stabilized alternatives.

### AL456.10 — Represent transition-state and activated-complex hypotheses

Represent candidate transition structures, geometry, energy, vibrational signature and reaction-path connectivity. Distinguish a transition-state model from a directly observed intermediate or an isolated stable species.

### AL456.11 — Construct reaction coordinates and potential-energy profiles

Represent reactant/product basins, intermediates, saddle points, reaction coordinates and multidimensional pathways on explicitly identified electronic surfaces. Preserve coordinate definition and method dependence.

### AL456.12 — Validate stationary points and reaction paths

Check gradient/stationary-point criteria, Hessian signatures and path connectivity with method-appropriate calculations. A single imaginary mode is interpreted in the declared model; it does not alone prove a mechanism in solution or experiment.

### AL456.13 — Represent competing reaction pathways

Construct alternative pathways with their own states, barriers, selectivity predictions, assumptions and evidence. Preserve parallel, sequential, branching, reversible and network pathways.

### AL456.14 — Relate kinetics to mechanism candidates

Derive or simulate rate behavior from a declared kinetic network and compare with measured rate laws. Preserve the fact that multiple mechanisms can share an observed rate law and one mechanism may change regime.

### AL456.15 — Represent empirical rate laws and reaction orders

Store rate law, units, partial orders, rate coefficient, concentration/activity basis, temperature, pressure and fit domain. Do not assume orders equal stoichiometric coefficients except when justified for an elementary step.

### AL456.16 — Build and solve kinetic reaction networks

Represent species, elementary fluxes, stoichiometric matrix, rate expressions, initial conditions, conservation relations and reactor boundary conditions. Distinguish deterministic, stochastic and spatially resolved kinetic models.

### AL456.17 — Model reversible reactions and microscopic consistency

Represent forward/reverse rates, equilibrium constants and thermodynamic consistency under declared standard states. Preserve detailed-balance assumptions and identify driven or non-equilibrium networks.

### AL456.18 — Model temperature dependence and activation parameters

Fit or evaluate Arrhenius/Eyring relationships only within validated temperature ranges. Distinguish empirical Arrhenius activation energy from activation enthalpy and Gibbs energy of activation.

### AL456.19 — Represent catalysis and catalytic cycles

Model catalyst participation, regeneration, active states, resting states, intermediates, deactivation and turnover. Distinguish homogeneous, heterogeneous, enzymatic, organo- and photocatalytic regimes without assuming catalyst identity from rate enhancement alone.

### AL456.20 — Represent solvent, medium and activity effects

Account for solvent polarity, hydrogen bonding, dielectric response, ionic strength, activity coefficients, proton transfer, viscosity, solvation and explicit/implicit solvent approximations. Preserve conditions and transfer limits.

### AL456.21 — Represent acid-base and proton-transfer pathways

Track proton donors/acceptors, pKa context, solvent/medium, protonation equilibria, concerted versus stepwise transfer and isotope effects. Do not treat aqueous pH rules as universal across media.

### AL456.22 — Represent redox and electron-transfer mechanisms

Track oxidation/reduction centers, electron count, potential, reorganization, donor/acceptor states, coupled proton transfer and electrode/solution conditions. Preserve distinction between formal oxidation state and charge distribution.

### AL456.23 — Represent radical and spin-dependent pathways

Track radical centers, spin multiplicity, spin conservation or crossing, initiation/propagation/termination roles and radical-pair alternatives. Do not assume spin-forbidden pathways are impossible under all coupling conditions.

### AL456.24 — Represent photochemical and excited-state reactions

Connect absorbed photons to AL-454 and AL-455 excited states, state preparation, relaxation, intersystem crossing, excited-state surfaces and photochemical branching. Preserve wavelength, photon flux, quantum yield and photophysical competition.

### AL456.25 — Represent heterogeneous and surface reaction mechanisms

Represent surface sites, adsorption states, coverage, site heterogeneity, diffusion, desorption, poisoning and surface reconstruction. Preserve material identity and condition under AL-451; do not treat a surface as a homogeneous bulk solution.

### AL456.26 — Represent stereochemical and regioselective outcomes

Track stereocenters, conformational constraints, facial selectivity, regioselectivity, stereospecificity and stereoselectivity with explicit substrate/product mapping. Distinguish observed product distribution from inferred transition-state geometry.

### AL456.27 — Represent isotope effects and atom tracing

Use isotopic labels and mass balance to test atom mapping, kinetic isotope effects and competing pathway hypotheses. Preserve exchange, scrambling, fractionation and analytical detection limits.

### AL456.28 — Represent reaction thermodynamics and energy accounting

Relate reaction enthalpy, Gibbs energy, chemical potentials, heat and work to AL-452 with declared standard states and system boundary. Do not infer rate from thermodynamic favorability.

### AL456.29 — Represent reaction dynamics beyond transition-state theory

When justified, represent trajectories, nonadiabatic dynamics, tunneling, recrossing, solvent friction and energy redistribution. State model regime and distinguish dynamical calculations from classical reaction-coordinate cartoons.

### AL456.30 — Infer mechanisms from orthogonal experimental evidence

Integrate kinetics, product distributions, spectroscopy, isotope labeling, stereochemistry, trapping, transient detection and perturbation studies. Preserve each evidence channel, alternative explanation and measurement limitation.

### AL456.31 — Test mechanism candidates against counterexamples

Generate discriminating predictions and falsification conditions for each candidate pathway. Reject or downgrade candidates that violate conservation, rate behavior, selectivity or reliable observations; retain unresolved alternatives.

### AL456.32 — Quantify uncertainty and identifiability

Separate parameter uncertainty, measurement noise, model-form uncertainty, species misassignment and structural non-identifiability. Determine which mechanism features are actually constrained by available data.

### AL456.33 — Explain catalytic and reaction selectivity causally

Explain observed rate, yield and selectivity through supported pathway comparisons, rate-controlling regimes and competing fluxes. Avoid asserting one universal rate-determining step where conditions or network change.

### AL456.34 — Bridge reaction mechanisms to process and material outcomes

Connect molecular pathway, kinetics and selectivity to AL-451 material changes and AL-452 energy/mass balances through explicit scale-up, transport and reactor assumptions. Preserve heat/mass-transfer limitations.

### AL456.35 — Revise, govern and communicate mechanism knowledge

Version hypotheses, evidence, assumptions, calculations and dependent claims. Route contradiction to AL-443, evidence quality to AL-421, durable promotion to AL-413, scientific test design to AL-429 and all physical interventions to AL-417.


### AL456.36 — Evaluate mechanism robustness across condition changes

Evaluate whether a proposed mechanism remains consistent when temperature, pressure, solvent, concentration, isotope composition, catalyst state or phase changes within a declared domain. Detect pathway switching, parameter drift and model breakdown; preserve condition-specific mechanism versions rather than extrapolating one pathway universally.

## 10. Acceptance boundary

Structural completeness requires exactly 36 algorithms, 63 invariants, 10 read-only projections and 96 unique sequential scenarios in eight groups of twelve. All scenarios remain NOT_STARTED until actually executed. No mechanism, reaction prediction, process-safety or experimental validation is implied by documentation alone.
