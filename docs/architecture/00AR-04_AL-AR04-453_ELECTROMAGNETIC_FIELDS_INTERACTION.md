# AL-AR04-453 — Electromagnetic Fields, Charges, Currents & Interaction with Matter

**Architecture family:** AL-AR04 Unified Cognitive Architecture  
**Status:** Specification L1 — proposal for review; not an implementation claim  
**Branch:** `al-ar04-453-electromagnetic-fields-interaction`  
**Dependency:** AL-452 (PR #216), based on AL-451  
**Owner:** Unified Cognitive Identity (AL-073), through a bounded electromagnetic-reasoning capability

## 1. Purpose

Specify how the single IThink mind reconstructs and reasons about electromagnetic phenomena: charge and current distributions, electric and magnetic fields, Maxwell equations, constitutive behavior of matter, induction, circuits, transients, waves, radiation, energy flow, forces, losses, shielding, compatibility and field-mediated energy conversion.

The capability must explain physical mechanisms rather than merely classify components or retrieve formulas. Every conclusion must declare source, boundary, regime, material model, reference frame, units, assumptions, provenance and uncertainty.

## 2. Architectural position and ownership

AL-453 is one capability of the existing unified cognitive identity, not a second electromagnetic agent, independent field simulator, material database, circuit registry or canonical field graph.

- AL-073: one continuing cognitive identity.
- AL-423: sole canonical World Model and physical-state owner.
- AL-448: predictive simulation, counterfactual execution and model-observation comparison.
- AL-449: spatial-temporal scenes, frames, trajectories and event relations.
- AL-450: mechanics, force, torque, contact and mechanical response.
- AL-451: substance/material identity, composition, microstructure and electromagnetic material properties.
- AL-452: energy accounting, thermodynamics, heat transfer, entropy and exergy.
- AL-095/100/247–250: causal models and causal experimentation; AL-453 consumes validated interfaces.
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

### 3.1 Sources and charges
Represent free/bound charge, charge density, current density, conduction current, displacement current, polarization and magnetization with spatial support, time dependence, units and provenance. Charge conservation is a structural constraint, not a heuristic.

### 3.2 Field quantities
Preserve distinctions:
- Electric field \(\mathbf E\), V/m.
- Electric displacement \(\mathbf D\), C/m².
- Magnetic field \(\mathbf H\), A/m.
- Magnetic flux density \(\mathbf B\), T.
- Current density \(\mathbf J\), A/m².
- Charge density \(\rho\), C/m³ (with surface/line forms separately typed).
- Scalar/vector potentials with gauge and reference conditions.
- Electromagnetic energy density and Poynting flux with declared medium and constitutive model.

### 3.3 Constitutive response
Material behavior is represented through relations among \(\mathbf D,\mathbf E,\mathbf B,\mathbf H,\mathbf J\), polarization and magnetization. Do not assume scalar, constant, isotropic, linear, local or frequency-independent parameters unless evidence and operating conditions justify them. Permittivity, permeability and conductivity can depend on frequency, temperature, field, direction, history, composition and microstructure. NIST's dielectric characterization work explicitly discusses anisotropy, dispersion, relaxation, sample homogeneity and measurement limitations. [Research 41]

### 3.4 Regimes
Classify electrostatic, magnetostatic, electroquasistatic, magnetoquasistatic, circuit/lumped, transmission-line, full-wave and radiative regimes. Regime selection depends on temporal variation, characteristic dimensions, wavelength, propagation delay, field coupling and required accuracy. No single circuit or field approximation applies universally.

## 4. Maxwell structure and conservation

The reasoning system preserves the four Maxwell relations in compatible integral/local forms, together with charge continuity and boundary conditions. It must track orientation, surface normals, signs, source terms, units and assumptions.

Faraday induction, Ampere-Maxwell displacement current and magnetic-flux continuity must remain explicit. Static approximations cannot be silently retained after a time-varying source invalidates them. Integral and differential formulations are alternative views of the same physical constraints, not unrelated rules.

## 5. Material and interface reasoning

Field behavior is linked to AL-451 material identities and states. The model preserves:
- conductivity and charge relaxation;
- permittivity, polarization, dielectric dispersion and loss;
- permeability, susceptibility, magnetization and hysteresis;
- anisotropy, inhomogeneity, coatings, interfaces and defects;
- frequency, temperature, field amplitude, orientation and sample history;
- reference-material traceability, fixture geometry, calibration and detection limits.

A material label alone is insufficient to select a constitutive model. A nominal datasheet value cannot be transferred blindly to a different frequency, temperature, orientation, process state or specimen.

## 6. Energy, force and cross-domain consistency

Electromagnetic energy storage and flow must reconcile with AL-452. Poynting flux, field energy, work on charges and dissipative terms are represented with compatible boundaries to prevent double counting. MIT's *Electromagnetic Fields and Energy* treats Poynting's theorem, energy storage, induction heating, dielectric heating, hysteresis losses and electromagnetic forces as connected topics. [Research 41]

Field-generated mechanical force/torque is connected to AL-450; temperature and material evolution to AL-451/452; spatial and temporal frames to AL-449. AL-453 does not duplicate those owners.

## 7. Reasoning workflow

1. Resolve the question, target phenomenon and required output.
2. Identify sources, materials, geometry, boundaries, ports and reference frame.
3. Classify charge/current distributions and enforce continuity.
4. Select field variables and compatible Maxwell formulation.
5. Identify material constitutive laws and their applicability.
6. Select physical regime: static, quasi-static, circuit, transmission line or full-wave.
7. Apply boundary and initial conditions.
8. Derive fields, potentials, currents, fluxes or forces with unit/sign checks.
9. Account for energy storage, flow, conversion and dissipation.
10. Compare predictions with observations and quantify uncertainty.
11. Diagnose residuals, probe perturbations, model limitations and alternative causes.
12. Explain provenance and route durable changes through AL-413/AL-443.

## 8. Model fidelity and numerical reasoning

Select analytic solutions, circuit reductions, transmission-line models, finite-element, finite-difference, method-of-moments or other field solvers only when justified by geometry, frequency, boundary conditions, material complexity and consequence. Preserve mesh/element formulation, boundary truncation, source representation, solver settings, convergence criteria and validation evidence. A converged numerical solution is not automatically a physically valid model.

## 9. Safety and authorization

This is a reasoning specification, not authorization to energize circuits, open enclosures, work on mains/high-voltage equipment, operate RF transmitters, microwave sources, lasers, strong magnets, pulsed-power devices or industrial machines. Physical measurements and interventions require AL-417 authorization, qualified personnel, applicable electrical/RF/laser/magnetic-field controls and equipment-specific procedures. Simulation does not establish exposure safety or authorize action.

## 10. Research status

Research 41 is a selected design dossier, not a systematic review, meta-analysis, standards certification or independent reproduction. MIT OpenCourseWare provides structured coverage of Maxwell integral laws, charge continuity, induction, field energy, Poynting flux, radiation, transmission lines and electromagnetic forces. NIST TN 1338 documents dielectric measurement, anisotropy, dispersion, relaxation and sample characterization limitations. [Research 41]

## 11. Algorithms

### AL453.01 — Resolve electromagnetic system, sources and boundary

Identify charges, current distributions, material regions, interfaces, conductors, dielectrics, magnetic media, radiation sources and observation region. Declare geometry, reference frame, time/frequency domain, boundary surfaces and source/field scope. Distinguish the physical system from a computational domain or measurement fixture.

### AL453.02 — Represent charge, current and continuity

Represent free/bound charge, volume/surface/line charge densities, conduction/displacement currents and their spatial-temporal support. Enforce charge continuity between charge accumulation and current divergence; distinguish conventional current direction from carrier motion.

### AL453.03 — Construct electric-field representation

Infer or calculate electric field from declared sources, boundary conditions and model regime. Preserve vector direction, units, spatial dependence, superposition and uncertainty. Distinguish field intensity from electric potential and avoid treating potential as a vector.

### AL453.04 — Construct magnetic-field representation

Infer or calculate magnetic field from currents, magnetization and time-varying electromagnetic state. Preserve distinction between magnetic field H and magnetic flux density B, their units, constitutive relation and boundary conditions.

### AL453.05 — Reason with Maxwell equations in integral and differential forms

Select integral or local form according to geometry, data and question. Preserve Gauss electric, Gauss magnetic, Faraday induction and Ampere-Maxwell relations; check divergence/curl constraints, orientation and units. Do not mix static, quasi-static and full electrodynamic assumptions.

### AL453.06 — Represent electric potential and voltage

Define reference potential and path/integral conditions. Distinguish potential difference from local electric field and terminal voltage from field integral where induced non-conservative electric fields make path dependence material.

### AL453.07 — Model conductors, dielectrics and insulators

Bind conductivity, permittivity, permeability, loss, frequency, temperature, field strength, anisotropy and geometry to AL-451 material identities. Distinguish ideal conductor/insulator assumptions from finite conductivity, leakage, dielectric loss and breakdown limits.

### AL453.08 — Model polarization and dielectric response

Represent bound-charge displacement, dipole orientation, permittivity tensor, frequency dispersion, relaxation, hysteresis and dielectric loss. Preserve field amplitude, frequency, temperature and sample method; do not assume constant scalar permittivity.

### AL453.09 — Model magnetization and magnetic response

Represent magnetic domains, susceptibility, permeability, saturation, remanence, coercivity, hysteresis and frequency-dependent losses. Distinguish B-H constitutive response from free-space identities and preserve material history.

### AL453.10 — Resolve electromagnetic boundary conditions

Apply interface continuity/jump conditions for normal/tangential field components using declared free surface charge/current and constitutive models. Preserve interface orientation, surface roughness, coatings and measurement uncertainty.

### AL453.11 — Reason about electrostatic configurations

For justified static charge configurations, use Coulomb/Gauss/potential/Poisson-Laplace approaches with boundary conditions and superposition. Detect when changing fields invalidate electrostatic assumptions.

### AL453.12 — Reason about magnetostatic configurations

For steady-current or magnetostatic conditions, use Ampere/Biot-Savart/vector-potential methods as appropriate. Preserve current closure, magnetic material response and boundary conditions; flag transient currents.

### AL453.13 — Model electromagnetic induction

Relate changing magnetic flux and field circulation to induced electromotive force and current under explicit loop orientation and sign convention. Distinguish transformer and motional contributions where applicable; do not infer induced voltage from field magnitude alone.

### AL453.14 — Analyze coupled circuits and fields

Connect lumped circuit quantities to distributed fields only when wavelength, geometry, parasitics and regime justify the reduction. Preserve port definitions, reference directions, field energy and external coupling.

### AL453.15 — Model resistance, capacitance and inductance as field-derived properties

Relate terminal parameters to geometry, material constitutive response, field distribution and frequency. Distinguish ideal lumped elements from distributed, nonlinear, lossy and parasitic behavior.

### AL453.16 — Analyze transient electrical and magnetic response

Represent initial conditions, switching, charge redistribution, inductive response, skin/proximity effects, relaxation and ringing. Distinguish natural modes, forced response, damping and measurement bandwidth.

### AL453.17 — Analyze AC and frequency-domain systems

Represent sinusoidal steady state, phasors, complex impedance/admittance, phase, RMS/peak conventions, harmonics and frequency-dependent material response. Keep transient startup separate from steady-state phasor solutions.

### AL453.18 — Model electromagnetic waves and propagation

Represent coupled time-varying electric/magnetic fields, wave speed, wavelength, polarization, impedance, dispersion, attenuation and propagation direction in a declared medium. Distinguish near-field/reactive region from radiative far-field where relevant.

### AL453.19 — Analyze reflection, transmission and impedance matching

Use interface and transmission-line models with declared characteristic impedance, termination, frequency and geometry. Preserve reflection/transmission coefficients, standing waves, mismatch and loss; do not apply lumped approximations beyond validity.

### AL453.20 — Reason about antennas and radiation

Relate time-varying source currents and charge distributions to radiated fields, antenna pattern, polarization, gain, bandwidth, efficiency and near/far-field behavior. Preserve orientation, environment, coupling and measurement configuration.

### AL453.21 — Model electromagnetic energy flow

Use Poynting-vector and compatible energy-balance reasoning to track field energy storage, flux through boundaries, work on charges and dissipation. Reconcile local field accounting with AL-452 system energy balance without double counting.

### AL453.22 — Model electromagnetic forces and torque

Relate field configurations to forces on charges, currents, dipoles and magnetized media using an appropriate stress/energy/momentum framework. Hand mechanical response and contact consequences to AL-450; avoid ambiguous force-density formulations without declared media and stress convention.

### AL453.23 — Analyze electromagnetic heating and losses

Represent Joule/Ohmic, dielectric, magnetic hysteresis, eddy-current, radiation and conductor losses with frequency, geometry, material and thermal boundary context. Route temperature evolution to AL-451/452.

### AL453.24 — Analyze shielding, grounding and return paths

Represent conductive/magnetic shielding, apertures, seams, bonding, ground/reference networks and return-current paths. Distinguish electrostatic shielding, low-frequency magnetic shielding and high-frequency enclosure behavior.

### AL453.25 — Reason about electromagnetic compatibility and interference

Identify source, coupling path, victim, frequency spectrum, impedance, common/differential mode, grounding and susceptibility. Separate conducted, radiated, capacitive and inductive coupling; preserve uncertainty and test setup.

### AL453.26 — Represent sensors, actuators and transducers

Explain how field variables become measurable electrical signals or mechanical/thermal effects in sensors, coils, Hall devices, transformers, motors and actuators. Preserve transfer function, calibration, bandwidth, loading and cross-sensitivity.

### AL453.27 — Reason about electric machines and converters

Trace field/circuit/mechanical energy conversion in motors, generators, transformers, inductors, solenoids and power converters. Keep machine design and control ownership external; connect mechanical work to AL-450 and energy balance to AL-452.

### AL453.28 — Represent electromagnetic interaction with matter

Model polarization, magnetization, conduction, reflection, absorption, scattering, penetration depth and material-dependent coupling. Preserve composition, microstructure, orientation, temperature and frequency from AL-451.

### AL453.29 — Assess nonlinear, anisotropic and dispersive media

Detect constitutive response dependent on field amplitude, direction, frequency, temperature, history or spatial location. Replace scalar constants with tensor/function/state descriptions when justified; preserve model range.

### AL453.30 — Handle radiation exposure and coupling limits

Classify non-ionizing RF/microwave/optical interactions and ionizing radiation as distinct regimes with different physics and safety frameworks. Do not infer exposure safety from a field simulation alone; require applicable standards and qualified review.

### AL453.31 — Select field-model fidelity and numerical method

Choose analytic, lumped, quasi-static, transmission-line, full-wave, finite-element, finite-difference or integral-equation models based on geometry, frequency, material complexity, boundary conditions and consequence. Preserve mesh, solver, convergence and model-form limitations.

### AL453.32 — Validate field models against observations

Compare predicted and measured fields, voltages, currents, spectra, forces and losses with calibration, probe perturbation, bandwidth and spatial sampling accounted for. Preserve residuals and competing diagnoses.

### AL453.33 — Reason about electromagnetic causality and intervention

Distinguish observed correlation, field-model prediction and causal intervention. Identify controlled source changes and expected responses; scientific experiment design belongs to AL-429 and physical execution/energization to AL-417.

### AL453.34 — Integrate electromagnetic knowledge into the unified World Model

Create task-scoped field, source, interface and coupling views over canonical AL-423 entities. Preserve identity, coordinates, time, provenance, uncertainty and links to material/energy/mechanical models without creating duplicate canonical registries.

### AL453.35 — Explain electromagnetic phenomena with derivation and provenance

Produce a traceable explanation from source/boundary definition through field equations, constitutive assumptions, model regime, calculations, measurements, uncertainty and unresolved limitations.

### AL453.36 — Revise electromagnetic beliefs and transfer validated knowledge

When evidence conflicts with a field model, preserve the prior version, localize affected assumptions and dependent conclusions, and route revision through AL-443 and AL-413. Do not self-modify code or silently promote a model beyond its validated domain.

## 12. Acceptance boundary

Structural completeness requires exactly 36 algorithms, 63 invariants, 10 read-only projections, and 96 unique sequential scenarios in eight groups of twelve. All scenarios remain NOT_STARTED until actually executed. No runtime capability, electromagnetic accuracy, EMC compliance, exposure safety or equipment certification is implied.
