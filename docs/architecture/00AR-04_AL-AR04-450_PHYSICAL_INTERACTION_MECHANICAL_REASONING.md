# AL-AR04-450 — Physical Interaction Understanding, Mechanics & Mechanism Reasoning

**Version:** 1.0. **Status:** research-informed architectural specification, documentary maturity L1.  
**Parent:** AL-AR04-449 Spatiotemporal Reasoning, Motion & Dynamic Systems.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-450 specifies the unified IThink mind's ability to understand physical interactions and explain changes in physical systems. It covers bodies, material properties, forces, moments, contacts, friction, impacts, constraints, joints, mechanisms, deformation, stability, energy transfer, physical regimes, model assumptions, evidence and physical feasibility.

It must support questions such as:
- Why did an object start, stop, rotate, slip, tip, deform, fracture or heat?
- Which bodies interacted, at which interfaces, and under what contact mode?
- What forces, moments, constraints and energy transfers could explain the observed change?
- Is a mechanism in equilibrium, stable, dynamically feasible or approaching a limit?
- Which physical model is appropriate, and which assumptions does it require?
- Does a mechanism explanation fit the observations better than competing explanations?
- What measurement or controlled experiment could distinguish the alternatives?
- What is known, inferred, assumed, simulated, estimated or still unknown?

**Core principle:** physical understanding is not a single equation solver or a black-box simulator. It is an evidence-grounded capability that combines typed quantities, qualitative mechanism knowledge, analytical relations, model-based simulation, observation and explicit uncertainty. Model fidelity is selected for the question and consequence, not assumed to be maximal by default.

## 2. Scope

AL-450 owns:
- physical-reasoning episode contracts and system-boundary declarations;
- physical-regime classification and model applicability selection;
- typed physical quantities, dimensions, units and conversion lineage;
- physical-property profiles with source, conditions and uncertainty;
- state descriptions for rigid, articulated and deformable bodies;
- interaction participants, interfaces and contact-mode hypotheses;
- force, moment, load-path and free-body accounts;
- equilibrium, stability, motion and dynamic-response reasoning;
- friction, rolling, sliding, impact and collision-response interpretation;
- joints, constraints, degrees of freedom and mechanism transmission;
- deformation, compliance and failure-mode hypotheses;
- energy, work, power, dissipation and relevant coupled effects;
- qualitative physical explanations and model-fidelity selection;
- model-assumption and applicability checks;
- observation/model comparison and discrepancy diagnosis;
- feasibility envelope reasoning and safety-hazard identification;
- experiment proposals routed through AL-429;
- traceable explanations and candidate knowledge updates.

## 3. Explicit non-scope

**Canonical-storage constraint:** AL-450 must not create a second physical-world database, body/material registry, mechanism graph, contact-history store, parameter warehouse or competing canonical physics model. It operates on canonical AL-423 references and task-scoped, versioned reasoning views; durable episode history remains AL-418, evidence/provenance governance AL-413, and domain model ownership remains with the relevant domain owners.

AL-450 does not own:
- canonical World Model, entity registry, durable geometry or scene history (AL-113/AL-423/AL-116);
- spatial-temporal event/trajectory representation (AL-449);
- generic prediction/simulation lifecycle and counterfactual rollout (AL-448);
- generic inference rules, proof graph and belief revision (AL-442/AL-443);
- causal model discovery or canonical causal graph ownership (AL-095/AL-100/AL-247–AL-250);
- scientific experiment governance and evidence adjudication (AL-429);
- durable knowledge promotion and provenance governance (AL-413);
- episodic memory (AL-418);
- perception and raw sensor interpretation (AL-114/AL-115);
- generic skills and procedural competence (AL-121/AL-446/AL-447);
- final value-based choice (AL-427);
- physical action, intervention, machine actuation or deployment authorization (AL-417);
- domain-specific certification, engineering sign-off or legal compliance decisions.

## 4. Owner boundaries and interfaces

| Owner | Canonical responsibility | AL-450 interface |
|---|---|---|
| AL-073 | single Cognitive Identity / unified runtime | one physical reasoning capability, not a second mind |
| AL-103 / AL-436 | language grounding and meaning | interpret physical descriptions and mechanism terminology |
| AL-113 / AL-423 | canonical cognitive/world state and World Model | reference canonical bodies, properties, events and model state |
| AL-114 / AL-115 | perception and multimodal binding | supply visual, tactile, acoustic, force, torque, thermal and other observations |
| AL-116 / AL-120 | stable identity, types and constraints | resolve body/material identity, quantity types and constraints |
| AL-118 / AL-119 | retrieval and chunking | retrieve standards, drawings, material data, observations and manuals |
| AL-121 / AL-446 / AL-447 | skill composition, procedural acquisition and meta-learning | consume physical constraints; learn procedures without owning physical laws |
| AL-179 / AL-180 | categorization and structural analogy | propose mechanism classes/analogies, not certify physical equivalence |
| AL-413 | durable knowledge governance | approve durable physical knowledge, parameter and model promotion |
| AL-417 | real-world observation/action lifecycle and authorization | authorize load tests, interventions, machine/robot actuation and deployment |
| AL-418 | episodic memory | retain durable physical episodes and experiment history |
| AL-420 | unified workflow orchestration | coordinate physical reasoning and experiment lifecycle |
| AL-421 | claim quality, evidence and calibration | assess evidence quality and confidence calibration |
| AL-423 / AL-449 | World Model and spatiotemporal reasoning | supply canonical state, geometry, trajectories and event timing |
| AL-427 | value evaluation and choice | prioritize physical questions and candidate decisions |
| AL-429 | scientific discovery and experiment design | design, review and adjudicate discriminating experiments |
| AL-434 | homeostasis and compute/resource limits | enforce compute, energy and deadline budgets |
| AL-435 | epistemic self-state and metacognition | report uncertainty and capability limits |
| AL-442 / AL-443 | inference and belief revision | derive and revise conclusions with dependencies |
| AL-448 | predictive simulation and model validation | execute general simulation/prediction episodes and compare model outcomes |
| AL-450 | physical interaction and mechanism reasoning | construct evidence-grounded physical explanations and constraints |

## 5. Fundamental distinctions

1. **Body:** a physical entity with boundary and state; not identical to a visual detection.
2. **System boundary:** declared separation between system and environment; determines which exchanges count as external.
3. **Physical quantity:** measurable property with kind, dimension, unit, value, conditions and uncertainty.
4. **Material property:** sourced parameter or range tied to material state, temperature, direction, processing and test method.
5. **Force:** vector interaction quantity; not the same as motion, velocity or energy.
6. **Moment/torque:** rotational effect of force about a declared point/axis; depends on reference and sign convention.
7. **Contact:** an interface state; geometric touching alone may not establish load-bearing contact.
8. **Friction:** tangential interaction subject to model-specific bounds and surface conditions; not a universal constant.
9. **Constraint:** admissible relation among states or motions; may be geometric, kinematic, dynamic, material or operational.
10. **Joint:** a physical/idealized connection with degrees of freedom, limits, compliance and possible backlash.
11. **Mechanism:** connected bodies and interactions that transmit or transform motion/force.
12. **Deformation:** change in shape/size; distinguish elastic, plastic, viscoelastic, damage and measurement artefact.
13. **Equilibrium:** force/moment balance under declared model and boundary conditions; not proof of stability.
14. **Stability:** response to perturbation over a declared time and operating regime.
15. **Energy:** state/transfer accounting within a declared system boundary; not synonymous with force or power.
16. **Model:** formalized assumptions and relations; not the physical system itself.
17. **Parameter estimate:** inferred numerical value conditional on data/model; not automatically a measured material constant.
18. **Simulation result:** output of a specified numerical method; not an observation or safety certificate.
19. **Physical feasibility:** consistency with declared physical and engineering constraints; not permission or authorization.
20. **Causal explanation:** claim about what produced an event; requires evidence and causal model ownership beyond temporal order or equation fit.

## 6. Quantity, dimension and unit contract

Every quantity must carry:
- quantity kind and dimensional signature;
- value or interval/distribution;
- unit and conversion lineage;
- reference frame/direction where applicable;
- measurement conditions and environmental state;
- source, instrument and calibration;
- uncertainty, covariance/dependencies and resolution;
- whether measured, inferred, assumed, fitted, nominal or simulated.

Dimensional homogeneity is necessary but not sufficient for equation validity. Unit conversion must not erase raw values. Quantities with matching dimensions may still have different semantic kinds. ISO 80000 series and SI conventions are reference inputs, not a replacement for domain-specific metrology or current applicable standards.

## 7. Physical model contract

A model declaration must identify:
- modeled bodies, system boundary and omitted components;
- physical regime and scale;
- governing relations/constitutive laws;
- initial and boundary conditions;
- constraints, contacts and interaction modes;
- material/property source and uncertainty;
- idealizations (rigid, linear, isotropic, frictionless, quasi-static, etc.);
- solver, numerical method, discretization and tolerances where applicable;
- validation evidence, applicability envelope and known failure cases.

The system must never silently assume a rigid body, linear elastic material, constant friction coefficient, ideal joint, no-slip contact, closed system, quasi-static regime or negligible dissipation.

## 8. Contact and mechanism reasoning

Contact is a mode-dependent interaction. Candidate modes include free motion, unilateral contact, sticking, sliding, rolling, impact, separation, adhesion, grasp, support and compliant contact. The representation must include contact geometry, normal/tangential directions, relative velocity, normal reaction, tangential force, compliance, friction model and uncertainty as available.

A gear train, belt drive, screw, cam, linkage, bearing, shaft or coupling is represented as a network of bodies, joints, constraints and transmission relations. Backlash, elastic deformation, friction, losses, lubrication, wear and operating limits must not disappear behind an ideal ratio.

## 9. Force, moment, energy and system-boundary reasoning

Force/moment accounts must identify bodies, external loads, internal interactions, reactions, points of application, coordinate frames and sign conventions. Action-reaction pairs must be represented consistently without double-counting internal forces in a whole-system balance.

Energy reasoning must distinguish stored energy, transfer across the system boundary and dissipation. A conservation statement must identify the conserved quantity, system boundary, time interval, omitted exchanges and model regime. Open systems require explicit input/output terms.

## 10. Model fidelity and resource rationality

The system may combine:
- qualitative rules and mechanism schemas;
- analytical equations and symbolic derivations;
- reduced-order approximations;
- numerical physical simulation;
- empirical predictive cues with bounded applicability.

A fast heuristic may be used for triage only if its domain is explicit and it does not masquerade as a physical derivation. Higher-fidelity simulation is not automatically more trustworthy: contact models, numerical solvers, discretization and parameter assumptions can produce substantial reality gaps. Model selection must consider question, consequence, evidence, uncertainty, computational cost and available validation.

## 11. Algorithms

### AL450.01 — Establish a physical-reasoning episode

Declare the target system, physical question, entities, spatial-temporal scope, operating regime, required fidelity, assumptions, acceptable uncertainty, resource budget and consequence class. Separate explanation, diagnosis, equilibrium assessment, mechanism analysis, feasibility and prediction requests.

### AL450.02 — Resolve canonical bodies and system boundaries

Resolve bodies, components, materials, mechanisms, supports, actuators and environment through AL-116/AL-423 references. Define the control volume/system boundary and preserve unresolved body identity or boundary hypotheses.

### AL450.03 — Classify the physical regime

Identify candidate domains and regimes: rigid-body, compliant contact, continuum/deformation, granular, fluid, thermal, electrical, magnetic, biological or coupled multi-physics. Do not apply a model outside its stated assumptions.

### AL450.04 — Resolve quantities, dimensions and units

Type each physical quantity by kind, dimension, unit, reference frame, measurement conditions and uncertainty. Check dimensional homogeneity and conversions against the applicable quantity system; retain original values and calibration lineage.

### AL450.05 — Construct physical-property profiles

Represent mass, density, inertia, geometry, material, stiffness, damping, friction, restitution, thermal/electrical properties and their conditions as sourced estimates or ranges. Do not infer a material constant from appearance alone.

### AL450.06 — Represent physical state and configuration

Bind pose, velocity, acceleration, angular state, deformation, temperature, charge, phase, contact state and internal variables to entity and time references. Distinguish observed state, inferred state and model state.

### AL450.07 — Identify interaction participants and interfaces

Identify bodies, contact patches, joints, constraints, fields and environmental interfaces. Preserve interaction-frame definitions, surface normals, tangential directions, contact geometry and evidence.

### AL450.08 — Classify contact and interaction modes

Represent candidate free motion, unilateral contact, sticking, sliding, rolling, impact, separation, adhesion, grasp, support, joint constraint and compliant contact as distinct modes with transition evidence.

### AL450.09 — Represent force and moment quantities

Represent force vectors, torques, points of application, reference frames, action-reaction pairs, distributed loads and load paths. Distinguish external loads, internal forces, constraint reactions and inferred net force.

### AL450.10 — Construct free-body and load-path accounts

Create auditable body-level force/moment accounts with boundaries, sign conventions, applied loads, reactions, constraints and omitted effects. Record unresolved loads instead of balancing them by invention.

### AL450.11 — Reason about equilibrium and stability

Evaluate static or quasi-static equilibrium, support polygons, center-of-mass projections, restoring/tipping tendencies and perturbation sensitivity under explicit assumptions. Distinguish local stability, global stability and mere instantaneous balance.

### AL450.12 — Reason about motion and dynamic response

Relate forces, moments, mass/inertia and observed accelerations using the selected mechanics model. Preserve external inputs, initial conditions, constraints, integration assumptions and residuals.

### AL450.13 — Analyze friction and tangential contact

Represent candidate static/kinetic friction regimes, friction cones or admissible bounds, normal load dependence, surface conditions, anisotropy and uncertainty. Do not assume one universal coefficient or Coulomb model for every interface.

### AL450.14 — Analyze impact and collision response

Represent pre-impact state, contact geometry, impulse, restitution assumptions, energy dissipation and post-impact observations. Distinguish idealized impact laws from measured real contact response.

### AL450.15 — Analyze rolling, sliding and relative motion

Determine whether contact kinematics support rolling without slip, sliding, spinning or mixed modes. Compare relative tangential velocity with measurement uncertainty and contact compliance.

### AL450.16 — Analyze joints, constraints and degrees of freedom

Represent revolute, prismatic, fixed, spherical, compliant and task-specific joints with axes, limits, backlash, friction, compliance and constraint dependencies. Check constraint consistency and mobility.

### AL450.17 — Analyze mechanisms and motion transmission

Trace power and motion transmission through gears, belts, chains, screws, cams, linkages, bearings, shafts, couplings and friction drives. Preserve ratios, directions, losses, backlash, elasticity and operating limits.

### AL450.18 — Analyze deformation and compliance

Represent elastic, plastic, viscoelastic, brittle, ductile and time-dependent response only under supported constitutive assumptions. Distinguish reversible deformation, permanent set, damage and measurement artefact.

### AL450.19 — Analyze material and structural failure hypotheses

Generate bounded hypotheses for yielding, fatigue, buckling, fracture, wear, creep, delamination, thermal damage and joint loosening. Require material condition, geometry, load history and applicable standard/evidence.

### AL450.20 — Analyze energy, work and power flows

Track kinetic, potential, elastic, thermal, electrical and dissipative energy where relevant. Identify system boundaries, transfers, storage and losses; do not treat conservation in an open system as a closed-system law.

### AL450.21 — Analyze heat and coupled physical effects

Identify thermal expansion, frictional heating, cooling, phase change and temperature-dependent material/viscosity effects when relevant. Route detailed thermal/electromagnetic/fluid models to domain owners and record coupling assumptions.

### AL450.22 — Infer interaction structure from observation

Combine kinematics, contact cues, force/torque sensors, sound, deformation and intervention traces to infer candidate physical interactions. Preserve modality provenance and alternative explanations.

### AL450.23 — Separate observation, parameter and mechanism hypotheses

Maintain distinct records for measured values, estimated parameters, model assumptions, inferred forces, candidate mechanisms and explanatory claims. A fitted parameter is not automatically a measured material property.

### AL450.24 — Build qualitative physical explanations

Construct rule-based explanations such as support loss, torque imbalance, friction threshold, constraint release or elastic restoring response. Attach preconditions and counterexamples; do not universalize heuristic cues.

### AL450.25 — Select an appropriate model fidelity

Choose among qualitative rules, analytical equations, reduced-order models, numerical solvers and high-fidelity simulation according to question, evidence, uncertainty, cost and consequences. Permit mixed strategies without conflating their epistemic status.

### AL450.26 — Check model assumptions and applicability

Check rigidity, continuity, small deformation, linearity, isotropy, homogeneity, quasi-staticity, no-slip, ideal joints, negligible losses and boundary conditions individually. Mark violated assumptions and limit conclusions.

### AL450.27 — Reconcile physical explanations with causal models

Translate candidate mechanisms and interaction traces to AL-095/100/247–250 causal owners and AL-429 inquiry. Distinguish physical constraint equations from evidence that a specific cause operated in a particular episode.

### AL450.28 — Compare physical models against measurements

Compare predicted and observed force, displacement, velocity, deformation, temperature, vibration and event timing using matched frames, units, boundary conditions and uncertainty. Retain residuals and non-comparability.

### AL450.29 — Diagnose physical-model discrepancy

Classify discrepancy into sensor/calibration error, wrong boundary, missing load, parameter uncertainty, contact-mode error, constitutive mismatch, numerical error, unmodeled coupling or regime shift. Preserve competing diagnoses.

### AL450.30 — Evaluate feasibility and operating envelopes

Check load, speed, torque, stress, strain, temperature, vibration, duty cycle, lubrication, fatigue and joint limits against sourced specifications and uncertainty. Separate nominal feasibility from robust margin.

### AL450.31 — Reason about mechanism safety and failure consequences

Identify pinch, crush, entanglement, ejection, overload, instability, stored-energy and thermal hazards as risk hypotheses. Require applicable standards, risk assessment and competent human review; no autonomous certification.

### AL450.32 — Design discriminating physical experiments

Propose observations or controlled tests that distinguish competing mechanisms, estimate parameters or falsify assumptions. Specify instrumentation, calibration, controls, confounders, sample size rationale and safety review; AL-429 governs scientific inquiry.

### AL450.33 — Learn reusable physical relations without overgeneralizing

Extract candidate invariant relations, dimensionless groups, mechanism patterns and parameter ranges from validated episodes. Preserve source domain, scale, material, regime and negative transfer evidence.

### AL450.34 — Explain a physical interaction with traceable evidence

Produce an explanation containing bodies, boundaries, interaction modes, force/moment accounts, constraints, energy flows, assumptions, evidence, uncertainty, model version and unresolved alternatives.

### AL450.35 — Route canonical updates and enforce authorization

Prepare versioned candidate updates for AL-423/AL-413 and route belief revisions to AL-443. Any physical intervention, load test, machine actuation, robot movement or deployment requires AL-417 authorization and qualified domain approval.

### AL450.36 — Audit reproducibility and close the episode

Record source data, units, calibration, body/material versions, boundary conditions, model equations, solver/parameter versions, residuals, reviewer decisions and applicability envelope. Close with unresolved questions and explicit validation status.

## 12. Output contract

Every AL-450 episode returns:
- question, system boundary, bodies and target interactions;
- physical regime, scale and applicability envelope;
- typed quantities, dimensions, units and measurement lineage;
- body/material property profiles and condition ranges;
- state, geometry, contact interfaces and interaction-mode hypotheses;
- free-body/load-path accounts and force/moment relations;
- joint, constraint and mechanism structure;
- deformation, failure and energy-flow hypotheses where relevant;
- selected model fidelity, equations, assumptions and solver details;
- evidence class for every claim: observed, measured, inferred, assumed, fitted, simulated or predicted;
- uncertainty, competing explanations and counterexamples;
- model/observation residuals and discrepancy diagnosis;
- feasibility margins and hazard hypotheses;
- proposed discriminating observations/experiments and authorization dependencies;
- candidate canonical updates and governance disposition;
- human review, unresolved questions and closure status.

## 13. Completion criteria

An episode is complete only for its declared bodies, system boundary, physical regime, scale, time range, operating conditions, model and evidence. It must state what is omitted and which assumptions are unverified. A force balance does not prove a causal story; a fitted coefficient does not prove a material property; a converged simulation does not prove physical accuracy; an equilibrium state does not prove stability; a feasible mechanism does not prove safety. Unresolved interactions and competing models remain explicit.

## 14. Research basis and limitations

Research 38 is a selected design dossier, not a systematic review or meta-analysis. It combines work on intuitive physical reasoning, hybrid heuristic/simulation strategies, contact mechanics in robotics, mechanical quantities and units, and contact-based manipulation. These sources motivate explicit interaction modes, model assumptions, uncertainty, resource-aware fidelity and independent validation. They do not establish that one physical model is adequate for all scales, materials or regimes.

## 15. Explicit non-claims

AL-450 does not claim that every physical phenomenon is Newtonian, that every contact obeys one universal friction law, that all materials are linear or isotropic, that visual contact proves force transmission, that equilibrium guarantees stability, that energy is conserved in an unspecified open system, that simulation outputs equal ground truth, or that a model that fits one operating regime transfers to another. It specifies a capability to be implemented and independently validated.
