# AL-455 — Invariants and Read-Only Projections

## 63 invariants

1. Every quantum model declares system boundary, particles, charge, isotope and environment.
2. State representation identifies vector, density operator, wavefunction or effective model and its basis.
3. Basis coefficients are not presented as directly observed physical properties.
4. Observables are distinct from state representations and measurement records.
5. Measurement context and outcome statistics are explicit.
6. Quantum numbers are used only when valid for the selected Hamiltonian and symmetry.
7. Electron count and charge state remain consistent with particle composition.
8. Electron exchange antisymmetry and Pauli constraints are preserved.
9. Fermionic and bosonic exchange symmetries are not conflated.
10. Spin, orbital angular momentum and total angular momentum remain distinct.
11. Angular momentum coupling scheme is explicit and may be mixed.
12. LS coupling is not assumed universally.
13. jj coupling is not assumed universally.
14. Configuration interaction and state mixing are preserved when relevant.
15. Atomic Hamiltonian lists included and omitted interaction terms.
16. Nuclear finite-mass, isotope and finite-size effects are not silently discarded.
17. Bound, metastable, autoionizing and continuum states remain distinct.
18. Electronic configurations are not equated with classical electron trajectories.
19. Molecular electronic-state labels preserve charge and spin multiplicity.
20. Orbital, valence-bond and wavefunction models remain identifiable as different representations.
21. Molecular geometry preserves coordinate convention and conformer identity.
22. Potential-energy surfaces are indexed by electronic state and method.
23. Born–Oppenheimer separation declares validity and nonadiabatic limitations.
24. Vibrational harmonic approximation is not confused with anharmonic dynamics.
25. Rotational rigid-body approximations preserve distortion limits.
26. Vibrational, rotational and electronic energy contributions remain distinguishable.
27. Isotopologue identity and reduced-mass effects are preserved.
28. Symmetry labels preserve molecular geometry and symmetry-breaking conditions.
29. Selection rules are tied to transition operator, multipole and symmetry.
30. Forbidden transitions are not treated as physically impossible in all circumstances.
31. Transition allowedness and transition intensity remain distinct.
32. Transition energies preserve state energies and uncertainty.
33. Radiative lifetimes, branching ratios and transition probabilities retain definitions.
34. Line center, line width, line shape and instrumental resolution remain distinct.
35. Doppler, pressure, natural and instrumental broadening are separately represented.
36. Stark, Zeeman, isotope and hyperfine shifts preserve physical origin.
37. Spectral assignments preserve calibration, reference, resolution and competing hypotheses.
38. NIST reference data preserve version, retrieval date, evaluation status and uncertainty.
39. Molecular spectra preserve vibrational, rotational, electronic and rovibrational labels.
40. External field models preserve field geometry and perturbative validity.
41. Collision models preserve channel, threshold, symmetry and relative-energy conditions.
42. Cross section is not equated with a unique microscopic reaction mechanism.
43. Ionization, attachment, dissociation and excitation channels remain distinct.
44. Open-system models preserve environment coupling and reduced-state assumptions.
45. Coherent evolution, relaxation, dephasing and decoherence remain distinct processes.
46. Measurement statistics predict distributions, not guaranteed individual outcomes.
47. State disturbance and detector imperfection are preserved in measurement models.
48. Parameter uncertainty, measurement noise, truncation and model error remain distinct.
49. Computational method, basis, functional and convergence evidence are recorded.
50. Numerical convergence is not treated as physical validation.
51. Gas-phase molecular data are not silently transferred to condensed-phase materials.
52. Microscopic-to-macroscopic bridges declare ensemble, density, phase and temperature.
53. Optical transition models remain compatible with AL-454.
54. Electromagnetic field effects remain compatible with AL-453.
55. Energy accounting reconciles with AL-452 without double counting.
56. Material properties remain owned by AL-451 and AL-423 canonical state.
57. Contradictory claims trigger dependency-aware AL-443 revision.
58. Durable knowledge promotion remains under AL-413 governance.
59. Scientific experiment design remains under AL-429.
60. Real-world experiments and hazardous operations require AL-417 authorization.
61. Every scenario remains NOT_STARTED until executed and documented.
62. No CI or GitHub Actions run is required or implied.

63. Entanglement claims preserve subsystem partition, state representation and measurement assumptions; statistical correlation alone is not sufficient evidence.

## 10 read-only projections

### IM455-P01 — Quantum system and state representation

System boundary, particle inventory, charge/isotope, state representation, basis and environment.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM455-P02 — Atomic configurations and term structure

Shells, subshells, configuration mixing, spin, angular momentum, parity and coupling scheme.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM455-P03 — Hamiltonian and interaction terms

Declared kinetic, Coulomb, relativistic, spin-orbit, hyperfine and field terms with omissions.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM455-P04 — Molecular geometry and electronic surfaces

Nuclear geometry, conformers, symmetry, electronic states and potential-energy surfaces.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM455-P05 — Vibrational, rotational and rovibronic structure

Normal modes, anharmonicity, rotational constants, coupling and isotopic dependence.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM455-P06 — Transitions and spectral assignments

Initial/final states, operators, selection constraints, line positions, strengths and provenance.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM455-P07 — Fields, collisions and continuum channels

External fields, state mixing, scattering channels, thresholds, ionization and dissociation.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM455-P08 — Open-system evolution and measurement

Preparation, evolution, relaxation, decoherence, measurement model and outcome statistics.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM455-P09 — Computational methods and uncertainty

Method, basis, approximation, convergence, uncertainty components and validation comparisons.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM455-P10 — Microscopic-to-macroscopic integration

Links to AL-451/452/453/454, ensemble assumptions, scale bridges and governance.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

## Ownership rule

These projections are task-scoped read-only views. They do not create a second canonical quantum graph, atomic/molecular database, spectroscopy registry, material store or independent simulation engine.
