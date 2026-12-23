# AL-456 — Invariants and Read-Only Projections

## 63 invariants

1. Every reaction model declares system boundary, phase, medium and conditions.
2. Species identity preserves charge, isotope, spin and relevant tautomer/conformer state.
3. Atom inventories are conserved across each balanced reaction representation.
4. Charge balance is checked independently of elemental balance.
5. Overall stoichiometry is not mistaken for an elementary reaction step.
6. Reaction sequence is distinguished from evidence-supported reaction mechanism.
7. Elementary-step molecularity is assigned only to a declared elementary step.
8. Candidate intermediates retain composition, structure, lifetime and evidence status.
9. Transition-state hypotheses are not represented as isolable stable intermediates.
10. Computed transition structures preserve electronic surface and method provenance.
11. Reaction-path validation includes appropriate stationary-point and connectivity checks.
12. One imaginary frequency is interpreted only within the declared computational model.
13. Atom mapping preserves ambiguity and alternative rearrangement pathways.
14. Bond-order changes are not treated as direct observations of electron trajectories.
15. Electron-pair arrows are explanatory bookkeeping, not literal classical trajectories.
16. Formal charge and oxidation state are distinct from electron-density distribution.
17. Spin and multiplicity constraints are preserved across candidate pathways.
18. Resonance representations are not counted as distinct chemical intermediates without evidence.
19. Reaction families may overlap and are not forced into exclusive categories.
20. Competing pathways and branching ratios remain representable.
21. Rate laws preserve units, conditions, standard states and fitted domain.
22. Reaction orders are not inferred from overall stoichiometric coefficients by default.
23. Rate constants and concentrations use consistent unit conventions.
24. Stoichiometric matrices preserve species ordering and sign convention.
25. Deterministic, stochastic and spatial kinetic models declare applicability conditions.
26. Reversible networks preserve forward/reverse consistency and equilibrium assumptions.
27. Thermodynamic favorability is not equated with kinetic accessibility.
28. Arrhenius activation energy is distinguished from activation enthalpy and Gibbs energy.
29. Temperature-dependent parameters preserve validated temperature range.
30. Catalyst participation and regeneration are represented without changing net stoichiometry incorrectly.
31. Catalyst rate enhancement does not by itself identify a catalytic mechanism.
32. Homogeneous, heterogeneous, enzymatic and surface catalysis remain distinct model contexts.
33. Solvent, ionic strength, activity and medium effects accompany kinetic claims.
34. Aqueous pH and pKa conventions are not transferred universally to other media.
35. Proton transfer preserves donor/acceptor, solvent and isotope context.
36. Redox models preserve electron balance, electrode/solution context and coupled proton transfer.
37. Radical pathways preserve spin, initiation, propagation and termination alternatives.
38. Photochemical pathways preserve photon spectrum, excited state and competing relaxation.
39. Surface pathways preserve site identity, coverage, adsorption and transport assumptions.
40. Observed stereoselectivity is not equated automatically with a unique transition-state geometry.
41. Isotope tracing preserves exchange, scrambling and detection-limit caveats.
42. Reaction energy accounting reconciles with AL-452 without double counting.
43. Nonadiabatic dynamics and tunneling are included only with explicit model assumptions.
44. Mechanism claims integrate orthogonal evidence and preserve each channel's provenance.
45. Alternative mechanisms remain active until evidence discriminates them.
46. Falsification tests specify predicted observations and detection capability.
47. Parameter uncertainty and structural non-identifiability remain distinct.
48. One matching rate law does not uniquely prove a mechanism.
49. Rate-determining language is qualified by conditions and network regime.
50. Process-scale predictions declare reactor, transport and scale-up assumptions.
51. Material transformation claims remain integrated with AL-451 and AL-423 ownership.
52. Optically driven reaction claims preserve AL-454 measurement and AL-455 excited-state interfaces.
53. Electromagnetic field effects remain compatible with AL-453.
54. Contradictions trigger AL-443 revision and dependent-claim re-evaluation.
55. Evidence quality and calibration remain under AL-421.
56. Durable knowledge promotion remains under AL-413 governance.
57. Scientific experiment design remains under AL-429.
58. Real-world chemical operations require AL-417 authorization and qualified review.
59. Every scenario remains NOT_STARTED until executed and documented.
60. No CI or GitHub Actions run is required or implied.


61. A mechanism's applicability domain is explicit across temperature, pressure, solvent, concentration and catalyst state.
62. Mechanism switching across conditions is represented as a condition-dependent change, not silently averaged into one universal pathway.
63. Reaction-network and process-scale predictions preserve parameter covariance and uncertainty propagation.

## 10 read-only projections

### IM456-P01 — Reaction system and species state

Boundary, phases, medium, conditions, species identity, isotopes, charges and spin states.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM456-P02 — Net stoichiometry and atom mapping

Balanced equation, atom/charge inventories, atom correspondences and unresolved mapping alternatives.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM456-P03 — Elementary-step candidates and reaction network

Elementary-step nodes/edges, molecularity, reversibility, branching and candidate pathways.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM456-P04 — Intermediates and transition-state hypotheses

Candidate structures, electronic surfaces, energies, lifetimes, geometry and validation status.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM456-P05 — Reaction coordinates and energy profiles

Reaction coordinates, stationary points, intermediates, barriers and method-dependent profiles.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM456-P06 — Kinetic model and rate-law evidence

Rate laws, units, rate constants, reaction orders, initial conditions, network equations and fit domain.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM456-P07 — Catalysis, solvent and reaction environment

Catalyst states, solvent/activity, pH, ionic strength, surface coverage and environmental conditions.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM456-P08 — Selectivity, isotope and photochemical evidence

Product ratios, stereochemistry, atom tracing, isotope effects, photon conditions and excited states.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM456-P09 — Mechanism alternatives and identifiability

Candidate mechanisms, supporting/contradicting evidence, uncertainty, confounders and discriminating tests.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM456-P10 — Process integration and governance

Links to AL-451–455, energy/mass balances, reactor assumptions, safety authorization and provenance.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

## Ownership rule

These projections are task-scoped read-only views. They do not create a second canonical chemistry graph, substance registry, reaction database, kinetic engine or durable memory store.
