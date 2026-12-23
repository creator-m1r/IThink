# AL-AR04-455 — Atomic, Molecular & Quantum Structure

**Architecture family:** AL-AR04 Unified Cognitive Architecture  
**Status:** Specification L1 — proposal for review; not an implementation claim  
**Branch:** `al-ar04-455-atomic-molecular-quantum-structure`  
**Dependency:** AL-454 (PR #218), based on AL-453  
**Owner:** Unified Cognitive Identity (AL-073), through a bounded microscopic-physics reasoning capability

## 1. Purpose

Specify how the single IThink mind understands atoms, ions, molecules and their quantum states; electronic configurations, spin, angular momentum, bonding, molecular geometry, potential-energy surfaces, vibration, rotation, spectra, transitions, fields, collisions, ionization, dissociation, state evolution, measurement and links to macroscopic chemistry/material behavior.

This capability must build explanatory relations between microscopic models and observed properties without confusing a mathematical representation with direct observation. A quantum state is not a tiny classical object following a hidden ordinary trajectory. State vectors, density operators, wavefunctions, observables and measurement records have distinct roles.

## 2. Architectural position and ownership

AL-455 is a capability of the existing unified cognitive identity, not a second quantum agent, independent physical World Model, quantum database or competing canonical entity store.

- AL-073: one continuing cognitive identity.
- AL-423: sole canonical World Model and physical-state owner.
- AL-451: material composition, phases, microstructure and macroscopic material-property ownership.
- AL-452: energy/thermodynamic accounting and heat/work transfer.
- AL-453: electromagnetic fields and field boundary conditions.
- AL-454: optical propagation, photon transport and optical measurement chain.
- AL-429: scientific experiment design and evidence synthesis.
- AL-442: formal inference and derivations.
- AL-443: belief revision and dependency invalidation.
- AL-413: durable knowledge governance.
- AL-421: claim quality, evidence and calibration.
- AL-417: real-world action authorization.
- AL-435: epistemic self-state and uncertainty.
- AL-118/120: retrieval and typed constraints.
- AL-449/448: spatial-temporal representation and predictive simulation.

AL-455 owns microscopic state/structure models, quantum-number validity, electronic/nuclear coupling, molecular quantum structure and scale-bridging interfaces. It does not duplicate canonical material identity, optical propagation, energy accounting or durable memory.

## 3. Quantum representation contract

Every microscopic model declares:
1. system boundary and particle composition;
2. charge, isotope, nuclear spin and environment;
3. state representation and basis;
4. Hamiltonian terms included and omitted;
5. symmetry and coupling scheme;
6. observables and measurement context;
7. approximation, truncation and computational method;
8. uncertainty, provenance and validation evidence.

A state vector and density operator are not interchangeable without conditions. A basis is a representational choice, not a physical label. Quantum numbers are valid only when compatible with the selected Hamiltonian and symmetry. Measurement outcomes are sampled evidence governed by a measurement model; predicted distributions are not guaranteed individual outcomes.

## 4. Atomic structure

Represent nuclear charge and finite-mass effects, electronic degrees of freedom, electron-nucleus and electron-electron interactions, shell/subshell structure, configuration mixing, spin, orbital and total angular momentum, parity, fine structure, hyperfine structure, isotope shifts, ionization and continuum states.

Electron configurations and term symbols are structured labels whose validity depends on coupling assumptions. LS coupling, jj coupling and intermediate coupling are alternative regimes, not universal naming schemes. Electron antisymmetry and Pauli constraints must be enforced. Approximate orbital pictures are useful models, not literal electron orbits.

## 5. Molecular structure and bonding

Represent nuclei, electrons, molecular orbitals, occupation, charge, spin multiplicity, point-group symmetry, equilibrium geometry, conformers and electronic potential-energy surfaces. Preserve alternatives between orbital, valence-bond and computed wavefunction descriptions.

The Born–Oppenheimer approximation separates electronic and nuclear motion when justified. Nonadiabatic coupling, conical intersections, vibronic mixing and excited-state dynamics require explicit treatment when the approximation breaks down.

Molecular energy levels include electronic, vibrational, rotational and coupled contributions. Rigid rotor and harmonic oscillator models are approximations; anharmonicity, centrifugal distortion, mode coupling, isotope effects and environmental shifts must remain representable.

## 6. Transitions and spectroscopy

A transition is characterized by initial/final states, energy difference, transition operator, multipole order, polarization, selection constraints, transition moment, probability, line strength and lifetime. Allowedness does not determine intensity; nominally forbidden transitions can occur through higher multipoles, mixing or other mechanisms.

Spectral lines preserve line center, line shape, natural width, Doppler/collisional broadening, Stark/Zeeman shifts, isotope shifts, instrumental function, calibration and assignment uncertainty. NIST ASD supplies evaluated atomic levels, lines, transition probabilities and ionization energies; it is reference evidence with explicit versioning, not a substitute for source provenance or critical comparison. [Research 43]

Molecular spectroscopy additionally distinguishes rotational, vibrational, rovibrational and electronic band systems, with isotope-specific constants and line assignments. NIST Chemistry WebBook and molecular microwave databases expose data and uncertainties for many species, but coverage is incomplete and source conditions differ. [Research 43]

## 7. Fields, collisions and open systems

External electric and magnetic fields can shift, split and mix states. Connect these effects to AL-453 with field geometry, strength, gauge/reference convention and perturbative validity.

Collision models preserve channels, thresholds, symmetries, relative energies, cross sections and interaction potentials. Ionization, electron attachment, dissociation and continuum processes are distinct channels.

Open-system descriptions preserve environmental coupling, relaxation, dephasing, decoherence and dissipation. Quantum measurement models preserve outcome distributions, instrument imperfections and state disturbance. Avoid unqualified claims that measurement simply reveals a pre-existing classical value.

## 8. Microscopic-to-macroscopic integration

Microscopic states can inform spectra, chemical properties and material behavior only through explicit scale bridges:
- state populations and ensembles;
- interaction and statistical assumptions;
- density, phase, temperature and environmental conditions;
- coarse-graining and discarded degrees of freedom;
- uncertainty and validation domain.

Do not infer bulk material properties from an isolated gas-phase molecule without a justified transfer model. Link optical transitions to AL-454, material state to AL-451 and energy accounting to AL-452. Preserve non-equilibrium and open-system conditions.

## 9. Computational methods and epistemic limits

Possible methods include exact/analytical solutions for limited systems, perturbation and variational approaches, Hartree–Fock, configuration interaction, density-functional approximations, coupled-cluster, multireference methods, molecular dynamics and scattering calculations. Method selection is task-dependent. Record basis sets, pseudopotentials, functionals, correlation treatment, relativistic effects, finite-size corrections, convergence, resource limits and known failure regimes.

Agreement with one reference datum does not validate all predictions. Numerical convergence does not prove model correctness. Reference database values carry scope, evaluation date, uncertainties and possible incompleteness.

## 10. Algorithms

### AL455.01 — Define quantum system and modeling boundary

Identify atom, ion, molecule, molecular ion, cluster or atom–field system; declare particle composition, charge, isotopic species, environment, external fields, temperature, phase and requested observable. Preserve whether the system is isolated, open, collisional or embedded.

### AL455.02 — Construct quantum state representation

Represent the system state in an explicitly chosen Hilbert-space representation: state vector, density operator, wavefunction, configuration expansion or effective state description. Record basis, normalization, symmetries, approximation and provenance; do not treat a basis coefficient as a directly observed physical property.

### AL455.03 — Declare observables, operators and measurement context

Define energy, position, momentum, angular momentum, spin, parity, dipole moment and other observables with operators, domains, units and measurement context. Distinguish state preparation, unitary evolution, measurement interaction and recorded outcome.

### AL455.04 — Represent quantum numbers and state labels

Assign quantum numbers only where they are valid labels for the selected Hamiltonian and coupling regime. Preserve principal, orbital, spin, total angular momentum, projection, parity, vibrational, rotational, nuclear-spin and symmetry labels with coupling scheme and uncertainty.

### AL455.05 — Model atomic nuclear-electron structure

Represent nuclear charge, isotope, mass, finite nuclear size where relevant, electron degrees of freedom and Coulomb interactions. Distinguish neutral atoms, ions and excited/autoionizing states; do not silently assume a point nucleus or infinite nuclear mass.

### AL455.06 — Construct electronic configurations and shell structure

Represent electron configurations, subshell occupancy, orbital basis, open/closed shells, configuration mixing and term structure. Enforce Pauli antisymmetry and electron count while preserving excited configurations and alternative assignments.

### AL455.07 — Represent identical particles, spin and antisymmetry

Apply fermionic antisymmetry for electrons and appropriate bosonic/fermionic exchange symmetry for nuclei or composite particles. Distinguish spin quantum numbers, spin projections and total coupled angular momentum.

### AL455.08 — Model angular momentum coupling

Select LS, jj, intermediate or other coupling schemes according to interaction scales and evidence. Preserve coupling transformations and mixed eigenvector composition; do not force pure LS coupling when spin-orbit or configuration interactions are significant.

### AL455.09 — Construct atomic Hamiltonian and energy terms

Declare kinetic, electron-nucleus, electron-electron, relativistic, spin-orbit, hyperfine, finite-mass, external-field and radiative terms included in the Hamiltonian. Preserve omitted terms as model limitations and estimate when they may affect target accuracy.

### AL455.10 — Represent molecular electronic structure and bonding

Represent molecular nuclei, electrons, molecular orbitals, occupation, symmetry, charge, spin multiplicity, bond order and electronic-state surfaces. Distinguish orbital pictures, valence-bond descriptions and computed wavefunctions as different models of the same system.

### AL455.11 — Model molecular geometry and potential-energy surfaces

Represent nuclear coordinates, equilibrium geometry, conformers, electronic potential-energy surfaces, minima, saddles, dissociation limits and nonadiabatic crossings. Preserve coordinate convention, electronic state, environment and calculation method.

### AL455.12 — Model Born–Oppenheimer separation and its limits

Separate electronic and nuclear motion only under a declared adiabatic approximation. Track nonadiabatic couplings, avoided crossings, conical intersections, vibronic mixing and conditions under which nuclear/electronic motion cannot be cleanly separated.

### AL455.13 — Represent molecular vibrations and normal modes

Represent vibrational coordinates, normal modes, symmetry, anharmonicity, mode coupling and vibrational state populations. Distinguish harmonic approximation from anharmonic potential and preserve isotopic mass effects.

### AL455.14 — Represent molecular rotation and rovibrational coupling

Represent rotational angular momentum, moments of inertia, rotational constants, centrifugal distortion, vibration-dependent rotation and molecular symmetry. Preserve linear/symmetric/asymmetric top classification and limits of rigid-rotor assumptions.

### AL455.15 — Represent molecular symmetry and selection constraints

Use point-group and permutation-inversion symmetry where applicable to classify states, transitions and degeneracies. Preserve the molecular geometry and symmetry breaking by environment, isotopic substitution, fields or vibronic coupling.

### AL455.16 — Model atomic and molecular electromagnetic transitions

Compute transition energies and transition moments from state pairs and interaction operators. Preserve multipole order, polarization, selection rules, transition probabilities, line strengths and forbidden-but-nonzero mechanisms.

### AL455.17 — Model absorption, emission and radiative lifetimes

Represent spontaneous/stimulated emission, absorption, branching ratios, oscillator strengths, Einstein coefficients, radiative lifetimes and population kinetics. Distinguish allowedness from transition intensity and lifetime.

### AL455.18 — Model spectral line positions, shapes and shifts

Represent line center, natural width, Doppler, pressure/collisional, Stark, Zeeman, isotope and instrumental broadening/shifts. Preserve line-shape model, temperature, pressure, velocity distribution, environment and unresolved blends.

### AL455.19 — Represent atomic and molecular spectra as evidence

Map measured spectra to candidate transitions and states while preserving calibration, resolution, signal-to-noise, background, line assignment, reference data and competing explanations. Spectral match alone does not establish unique species or mechanism.

### AL455.20 — Model atom and molecule interactions with external fields

Represent Stark, Zeeman, hyperfine, electric/magnetic dipole, field-induced mixing and polarization with field geometry and strength. Connect to AL-453 while preserving perturbative versus nonperturbative regime.

### AL455.21 — Model collisions and scattering between microscopic systems

Represent collision partners, relative energy, impact parameter or partial waves, interaction potential, channels, cross sections, resonances and inelastic outcomes. Preserve threshold, symmetry and approximation; do not infer reaction mechanism from cross section alone.

### AL455.22 — Model ionization, attachment and dissociation thresholds

Represent ionization energy, electron affinity, dissociation energy, thresholds, continuum states, resonances and channel energetics. Distinguish bound, metastable, quasi-bound and continuum states.

### AL455.23 — Represent quantum state evolution and open-system effects

Represent time evolution under a declared Hamiltonian or open-system generator. Preserve preparation, coherent evolution, relaxation, decoherence, dephasing, dissipation and environmental coupling; do not label a reduced state as a pure state without evidence.

### AL455.24 — Model quantum measurement and outcome statistics

Represent measurement operators/POVM or declared measurement model, outcome probabilities, repeated-trial statistics, detector imperfections and state disturbance. Distinguish prediction of a distribution from prediction of an individual outcome.

### AL455.25 — Represent uncertainty, approximation and model error

Separate parameter uncertainty, state uncertainty, measurement noise, basis truncation, numerical error, model-form error and environmental variability. Preserve covariance and correlations where they affect derived quantities.

### AL455.26 — Model isotope effects and nuclear structure contributions

Represent isotope-specific masses, nuclear spin, hyperfine constants, isotope shifts, reduced mass and nuclear-size contributions. Distinguish isotope substitution from chemical identity change and preserve isotopologue labels.

### AL455.27 — Connect electronic structure to chemical properties

Relate state occupancy, orbital energies, electron affinity, ionization energy, charge distribution, spin and bonding to chemical reactivity and material properties as supported hypotheses. Do not equate orbital pictures with directly observed electron paths.

### AL455.28 — Connect microscopic states to macroscopic material behavior

Aggregate microstate populations and interaction models into AL-451 material properties only with declared statistical ensemble, phase, temperature, density and scale assumptions. Preserve the boundary between isolated-species data and condensed-phase behavior.

### AL455.29 — Integrate atomic and molecular spectroscopy with optical models

Connect transition frequencies, line strengths, polarization and radiative processes to AL-454 optical propagation, source and detector models. Preserve spectral resolution and instrument response.

### AL455.30 — Integrate microscopic energy accounting with thermodynamics

Reconcile level populations, excitation, ionization, radiation and collision energy with AL-452 energy balances. Preserve system boundaries, bath exchange and non-equilibrium conditions.

### AL455.31 — Select computational method and approximation fidelity

Select analytical solutions, perturbation theory, variational methods, configuration interaction, Hartree–Fock, density-functional approximations, coupled-cluster, multireference, molecular dynamics or scattering methods according to system and target. Record basis, functional, truncation, convergence and applicability.

### AL455.32 — Validate computed states and reference data

Compare calculated levels, transition strengths, spectra, constants and state assignments with critically evaluated data and calibrated measurements. Preserve reference-data version, provenance, uncertainty, completeness and disagreement.

### AL455.33 — Explain quantum models without classical misrepresentation

Explain state, probability amplitude, observable, measurement, superposition, entanglement and uncertainty without turning them into classical trajectories or hidden deterministic narratives. Clearly distinguish mathematical representation, physical interpretation and measured evidence.

### AL455.34 — Revise microscopic knowledge and preserve unified identity

Version microscopic conclusions and dependent macroscopic claims; contradictions trigger AL-443 revision and AL-413 governance. Reuse AL-423 canonical entities and integrate with AL-451/452/453/454 without creating a duplicate quantum knowledge graph or independent physics agent.

### AL455.35 — Coordinate atomic and molecular cognition across scales

Coordinate state-level, spectroscopic, chemical and material descriptions through explicit scale-bridging contracts. Preserve coarse-graining assumptions, discarded degrees of freedom, domain limits and unresolved micro-to-macro explanations.


### AL455.36 — Represent entanglement and nonclassical correlations

Represent composite-system states, subsystem partitions, tensor-product structure, entanglement witnesses or declared entanglement measures, and correlations that cannot be reproduced by the selected separable-state model. Preserve basis, partition, mixedness, measurement context and evidence; distinguish entanglement from ordinary statistical correlation and do not infer it from correlation alone.

## 11. Acceptance boundary

Structural completeness requires exactly 36 algorithms, 63 invariants, 10 read-only projections and 96 unique sequential scenarios in eight groups of twelve. All scenarios remain NOT_STARTED until actually executed. No quantum-chemistry accuracy, spectroscopy traceability, chemical identification or experimental certification is implied.
