# AL-AR04-452 — Energy Understanding, Thermodynamics & Inter-System Energy Transfer

**Architecture family:** AL-AR04 Unified Cognitive Architecture  
**Status:** Specification L1 — proposal for review; not an implementation claim  
**Branch:** `al-ar04-452-energy-thermodynamics-transfer`  
**Dependency:** AL-451 (PR #215), itself based on AL-450  
**Owner:** Unified Cognitive Identity (AL-073), through a bounded energy-reasoning capability

## 1. Purpose

Specify how the single IThink mind understands energy as a conserved physical accounting quantity, recognizes distinct energy stores and transfer mechanisms, reasons about thermodynamic constraints, and explains conversion, transport, storage, irreversibility, efficiency and energy-balance discrepancies across physical systems.

The capability must support engineering, scientific and everyday reasoning without reducing thermodynamics to formula lookup. It must reconstruct the system boundary, choose a valid model, preserve signs and units, account for every relevant transfer, distinguish measured facts from assumptions, and explain what remains unknown.

## 2. Architectural position

AL-452 is not a second mind, energy agent, thermodynamics database, simulation engine, or canonical energy-flow graph. It is a reasoning capability of the existing unified cognitive identity. It creates task-scoped views over canonical entities and relations in AL-423 and uses the existing provenance and governance systems.

- AL-073: one continuing cognitive identity.
- AL-423: sole canonical World Model and physical-state owner.
- AL-448: predictive simulation, counterfactual execution and model-observation comparison.
- AL-449: spatial-temporal scene, frames, trajectories and event relations.
- AL-450: mechanics, force, torque, contact and mechanical interaction.
- AL-451: substance, material state, phase and transformation.
- AL-095/100/247–250: causal models and causal experimentation; AL-452 consumes their validated interfaces, does not own causal discovery.
- AL-429: scientific experiment design and evidence synthesis.
- AL-442: formal inference and derivations.
- AL-443: belief revision and dependency invalidation.
- AL-421: claim/evidence quality and calibration.
- AL-413: durable knowledge governance and promotion.
- AL-417: real-world action authorization, safety controls and execution records.
- AL-434: resource/homeostasis constraints.
- AL-435: epistemic self-state and metacognitive uncertainty.
- AL-441: executive sequencing and cognitive control.

## 3. Core ontology

### 3.1 System and boundary
Every energy account declares: system identity; control mass or control volume; boundary surfaces; included/excluded subsystems; environment/reference state; time interval; spatial frame; ports; mass streams; and whether the model is open, closed or isolated. Idealizations must be explicit and compared with leakage and uncertainty.

### 3.2 Energy stores
Depending on the system, represent internal, kinetic, gravitational/potential, elastic/strain, chemical, electrical, magnetic, electromagnetic/radiant, nuclear and latent/phase-associated energy. These are modelling categories, not always mutually exclusive independent reservoirs. The model must define its decomposition to avoid double counting.

### 3.3 Transfers
Represent heat transfer, work, mass-carried energy, radiation, electrical transfer and other field-mediated exchange as boundary-crossing processes. Heat and work are not state properties stored in an object; their values depend on the process path and sign convention.

### 3.4 State quantities and process quantities
State functions include internal energy, enthalpy, entropy and appropriate thermodynamic potentials. Process quantities include heat and work. Temperature is a state variable, not an amount of energy. Power is a rate, not energy. Heat flux is not total heat.

### 3.5 Thermodynamic laws
- Zeroth-law reasoning: operational thermal-equilibrium relations and temperature measurement.
- First-law reasoning: conservation/accounting across a declared boundary, including mass and work/heat transfers.
- Second-law reasoning: entropy balance, irreversibility and constraints on process direction/efficiency.
- Third-law and low-temperature claims only when the domain and data warrant them.

Do not turn textbook shorthand into a model without declaring conventions and scope.

## 4. Sign, units and dimensional contract

Every quantity record carries: semantic kind; dimensional signature; unit; magnitude or interval; sign convention; reference state; frame/direction if applicable; measurement time; conditions; source; calibration; uncertainty; epistemic status; and transformation lineage.

A balance must state whether positive heat/work means transfer into or out of the system. The implementation must not mix conventions between sources. Distinguish J from W, temperature from temperature difference, absolute temperature from Celsius offset, and total energy from specific/molar energy.

## 5. Reasoning procedure

1. Resolve the question and relevant goal.
2. Select the physical system and declare its boundary/time interval.
3. Identify state variables, energy stores and transfer ports.
4. Identify mass flows and mechanical/electrical/radiative interfaces.
5. Normalize quantities, units, reference states and signs.
6. Choose the simplest model whose assumptions are valid for the question.
7. Write a complete balance with accumulation and all relevant terms.
8. Check dimensions, signs, conservation and second-law feasibility.
9. Compare with measurements and quantify residuals/uncertainty.
10. Diagnose missing paths, transient terms, boundary mistakes or model inadequacy.
11. Explain the result with provenance and limits.
12. Route new durable claims through AL-413 and contradictions through AL-443.

## 6. Model selection and fidelity

Use qualitative reasoning, lumped-parameter balances, thermal/electrical networks, continuum equations, thermodynamic property tables or coupled numerical models according to the question, consequence, evidence, scale, time resolution and computational budget. Do not default to high-fidelity simulation. AL-448 owns simulation execution; AL-452 supplies structured assumptions and checks.

## 7. Domain coverage

- thermal: conduction, convection, radiation, contact resistance, heat exchangers, insulation, storage and phase change;
- mechanical: force-displacement, torque-angle, pressure-volume work, frictional dissipation and mechanical-to-thermal conversion;
- electrical/electromagnetic: voltage-current work, fields, storage, conversion and resistive/dielectric/magnetic losses;
- chemical/electrochemical: reaction energy, chemical potential, cell potentials, heat release/absorption and operating conditions;
- fluid/process: enthalpy carried by mass, flow work, kinetic/potential terms, mixing and phase transport;
- industrial systems: motors, drives, furnaces, compressors, refrigeration, pumps, production lines, heat recovery and energy cascades.

## 8. Conservation, irreversibility and exergy

Energy conservation does not imply that all energy remains equally available for useful work. Entropy generation and exergy destruction characterize irreversibility relative to a declared environment. The system must not equate energy efficiency with exergy efficiency, or assume all waste heat is practically recoverable.

## 9. Uncertainty and discrepancy

No energy balance may be forced to close by silently adjusting a measured value. Residuals are first-class outputs. Candidate causes include missing mass flow, heat leak, unmeasured shaft/electrical work, sensor bias, wrong sign, unit mismatch, boundary misplacement, transient accumulation, correlated uncertainty and invalid constitutive assumptions.

## 10. Safety and authorization

This is a reasoning specification, not authorization to operate boilers, pressure systems, batteries, high-voltage equipment, furnaces, reactors, cryogenic systems or industrial machinery. Experiments, sampling, energization, heating, pressurization, chemical handling and control changes require AL-417 authorization, competent domain review and applicable procedures. A predicted safe state or simulated result does not authorize an intervention.

## 11. Research status

Research 40 is a selected design dossier, not a systematic review, meta-analysis, implementation proof or independent reproduction. Sources support terminology and core principles; domain-specific engineering correlations require separate validation and applicability checks.

## 12. Algorithms

### AL452.01 — Define thermodynamic system and boundary

Identify the object, subsystem or control volume under study; declare boundary geometry, reference frame, time window, interfaces, included fields and omitted domains. Distinguish open, closed and isolated idealizations from actual leakage, exchange and uncertainty. Boundary changes create a new accounting view, not a new physical reality.

### AL452.02 — Classify energy stores and state variables

Represent internal, kinetic, potential, chemical, elastic, electromagnetic, nuclear and other domain-relevant stores without assuming every category is independently measurable. Attach state variables, reference levels, model scope, units, conditions and provenance; avoid double counting coupled descriptions.

### AL452.03 — Represent energy transfer mechanisms

Classify heat, work, mass-carried energy, radiation, electrical transfer, mechanical coupling and field-mediated exchange by mechanism and boundary crossing. Heat and work are process transfers, not substances stored inside an object.

### AL452.04 — Normalize quantities, dimensions and sign conventions

Resolve energy, power, heat flux, temperature, entropy, enthalpy, heat capacity, conductivity and efficiency into typed quantities with dimensions, units, reference states and explicit signs. Never silently mix conventions or energy and power.

### AL452.05 — Build first-law balance

Construct an auditable balance of stored-energy change and all boundary transfers, including mass flows, work modes, heat and radiation where relevant. Preserve sign convention and accumulation term; report residual rather than forcing closure.

### AL452.06 — Account for open-system mass and energy flows

Track inlet/outlet streams, composition, flow rate, enthalpy and relevant kinetic/potential terms across declared control surfaces. Distinguish steady, transient and quasi-steady assumptions and identify unmeasured streams.

### AL452.07 — Represent thermodynamic state and path

Separate state functions from path-dependent transfer quantities. Preserve initial/final states and process path; avoid inferring heat or work from state endpoints alone when path information is absent.

### AL452.08 — Reason about temperature and thermal equilibrium

Treat temperature as a state variable with measurement method, scale, sensor lag and spatial distribution. Distinguish thermal equilibrium, local equilibrium, transient gradients and apparent sensor agreement.

### AL452.09 — Model heat conduction

Represent conduction using geometry, material conductivity, anisotropy, contact resistance, boundary conditions and temperature gradients. Record validity limits for Fourier-type approximations and avoid treating conductivity as universal.

### AL452.10 — Model convection and fluid-mediated heat transfer

Separate fluid transport from boundary heat exchange; record fluid properties, flow regime, geometry, surface condition and correlation range. Distinguish natural, forced and mixed convection and uncertainty in empirical coefficients.

### AL452.11 — Model thermal radiation exchange

Represent emitting/absorbing surfaces, temperature, spectral assumptions, emissivity, view factors, surroundings and participating media. Distinguish net radiative exchange from gross emission and document grey/diffuse approximations.

### AL452.12 — Integrate coupled heat-transfer paths

Compose conduction, convection, radiation, contact and fluid transport into a network or field description without losing interface temperatures, resistances or parallel paths. Detect double counting and omitted thermal bridges.

### AL452.13 — Represent entropy and second-law constraints

Track entropy change and entropy transfer/production under stated system boundary and model assumptions. Distinguish entropy as a state function from heat transfer; identify irreversibility without equating entropy with disorder alone.

### AL452.14 — Assess process direction and thermodynamic feasibility

Use appropriate potentials and constraints (for example Gibbs or Helmholtz energy) to assess direction/equilibrium only under declared conditions. Do not infer reaction rate, timescale or mechanism from thermodynamic favorability.

### AL452.15 — Reason about exergy and energy quality

Estimate maximum useful work relative to a declared environment/reference state. Distinguish energy quantity from work potential, account for irreversibility and avoid treating exergy as conserved across real processes.

### AL452.16 — Represent energy conversion chains

Trace input, intermediate stores, conversion devices, outputs and losses across mechanical, thermal, electrical, chemical and other domains. Keep conversion efficiency boundary- and operating-point-specific.

### AL452.17 — Analyze power, rate and transient response

Distinguish energy amount from transfer rate; represent time-resolved power, accumulation, response delay, duty cycle and peak/average values. Integrate over time only with adequate sampling and uncertainty.

### AL452.18 — Model thermal storage and heat capacity

Represent sensible, latent and reaction-associated storage separately; bind heat capacity to phase, temperature range, pressure, composition and process. Distinguish lumped capacity from spatially distributed thermal mass.

### AL452.19 — Represent phase-change energy

Track latent heat, phase fractions, coexistence, hysteresis, supercooling/superheating and transformation path using AL-451 material-state references. Do not assume a single transition temperature for mixtures or non-equilibrium processes.

### AL452.20 — Reason about chemical and electrochemical energy

Link reaction enthalpy/free energy, composition, chemical potential, electrical potential and operating conditions through AL-451/causal owners. Distinguish reversible potential from actual voltage, heat generation and kinetic overpotential.

### AL452.21 — Represent electrical energy transfer and storage

Model electrical work/power, voltage/current conventions, field/storage elements and conversion losses with circuit/system boundaries. Distinguish energy delivered, dissipated, stored and recoverable; respect transient and AC conventions.

### AL452.22 — Represent mechanical work and energy exchange

Connect force-displacement, torque-angle and pressure-volume work to AL-450 mechanical reasoning while preserving path, boundary and sign. Do not substitute force or torque for energy without displacement/rotation.

### AL452.23 — Represent fluid-flow energy transport

Account for mass-flow enthalpy, kinetic/potential energy and pressure-flow work under a consistent control-volume convention. Identify compressibility, phase change, leakage and flow measurement uncertainty.

### AL452.24 — Analyze thermal networks and heat exchangers

Partition hot/cold streams, walls, fouling, losses, bypasses and storage. Preserve inlet/outlet states, heat-capacity rates, effectiveness assumptions and measurement residuals; do not assume ideal counterflow or perfect insulation.

### AL452.25 — Reason about insulation and thermal leakage

Represent thermal bridges, joints, radiation gaps, convection paths, moisture and degradation. Distinguish nominal material conductivity from installed assembly performance and inspect boundary conditions.

### AL452.26 — Model energy cascades and waste-heat recovery

Identify temperature grade, timing, flow compatibility, contamination, pressure and conversion constraints before matching source to sink. Preserve recoverable fraction and practical exergy limitations.

### AL452.27 — Evaluate efficiency and performance metrics

Define numerator, denominator, boundary, operating regime, reference condition and time basis for every efficiency or coefficient of performance. Keep first-law efficiency, exergy efficiency and service outcome distinct.

### AL452.28 — Track uncertainty and measurement quality

Propagate instrument accuracy, calibration, sampling, sensor placement, model parameters, correlated errors and unobserved flows. Report interval/residual and dominant uncertainty contributors rather than false precision.

### AL452.29 — Diagnose energy-balance residuals

Classify residuals as measurement mismatch, omitted transfer, boundary error, sign/unit mistake, transient accumulation, model inadequacy or unresolved discrepancy. Preserve competing explanations and do not silently tune away residuals.

### AL452.30 — Compare measured, inferred and simulated energy states

Maintain epistemic tags for measured, calculated, inferred, fitted, reference, simulated and assumed values. Bind every derived quantity to exact input versions, equations, solver settings and applicability.

### AL452.31 — Construct multi-domain energy-flow graphs

Represent components, stores, ports, transfer paths, direction, rate, constraints and provenance in a task-scoped graph over canonical AL-423 entities. Preserve bidirectional and reversible paths where physics permits.

### AL452.32 — Reason about energy conservation across nested boundaries

Reconcile subsystem and whole-system balances without double counting internal exchanges. Internal transfer cancels only when both sides and sign conventions are consistently represented.

### AL452.33 — Evaluate dynamic energy-system stability and control

Describe state, disturbances, feedback, delay, saturation and operating envelopes for energy systems. AL-441 coordinates cognitive operations; AL-448 owns predictive simulation; no controller output is authorized by this specification.

### AL452.34 — Plan discriminating measurements and experiments

Identify which uncertain transfer, store or parameter dominates the question; propose safe measurements or experiments and expected discriminating observations. AL-429 owns scientific design; AL-417 governs real-world execution.

### AL452.35 — Explain energy transformations with traceable derivations

Produce a human-readable account from boundary definition through quantities, balances, assumptions, evidence, uncertainty and unresolved residuals. Every conclusion must point to supporting inputs and model version.

### AL452.36 — Revise energy models and preserve learning

When observations contradict a model, localize affected assumptions and dependencies, preserve prior versions and alternatives, and route justified changes to AL-443/AL-413. Do not rewrite canonical World Model state or self-modify code.

## 13. Acceptance boundary

The specification is structurally complete only when algorithm IDs, invariants, projections, scenarios and source index agree. All validation scenarios remain NOT_STARTED until executed. No runtime capability, accuracy, certification or safety assurance is implied.
