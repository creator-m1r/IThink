# AL-452 — Invariants and Read-Only Projections

## 63 invariants

1. Every energy account identifies a bounded physical system and observation interval.
2. Open, closed and isolated are declared model assumptions, not inferred labels without evidence.
3. Boundary changes produce a new accounting view and preserve the original boundary record.
4. Every included energy store has a declared semantic definition and decomposition.
5. Potential-energy reference levels are explicit and cannot silently change between compared states.
6. Overlapping energy decompositions are checked for double counting.
7. Heat is represented as energy transfer across a boundary, not a stored substance.
8. Work is represented as process-dependent transfer, not a state property.
9. Power is distinguished from energy amount.
10. Heat flux is distinguished from integrated heat transfer.
11. Temperature is not treated as an amount of energy.
12. All quantities carry dimensional signatures and units.
13. Sign conventions are explicit for every balance.
14. Absolute temperature and temperature difference are not conflated.
15. Total, specific and molar quantities remain distinct.
16. Mass-flow energy terms are included when the boundary is open.
17. Transient accumulation is not omitted without a justified steady-state condition.
18. Every balance includes all known relevant heat, work, mass and field transfers.
19. Internal exchanges cancel only across a consistently defined combined boundary.
20. Balance residuals are preserved rather than silently forced to zero.
21. State functions are distinguished from path-dependent quantities.
22. Thermal equilibrium claims preserve sensor resolution and spatial nonuniformity.
23. Conduction models preserve geometry, conductivity conditions and interface resistance.
24. Convection models preserve flow regime and correlation applicability.
25. Radiation models preserve emissivity, view-factor and spectral assumptions.
26. Coupled heat-transfer paths are checked for missing and duplicated terms.
27. Entropy is not equated with heat or a simplistic disorder label.
28. Entropy production and entropy transfer are separately represented.
29. Second-law feasibility is checked under declared assumptions.
30. Thermodynamic favorability is not equated with reaction rate.
31. Exergy is relative to an explicit environment/reference state.
32. Energy efficiency and exergy efficiency are distinct metrics.
33. Conversion efficiency preserves system boundary and operating point.
34. Latent and sensible heat storage are not conflated.
35. Phase-change hysteresis and non-equilibrium behavior are preserved where relevant.
36. Electrical and mechanical sign conventions are independently explicit.
37. Force or torque alone is not treated as work without displacement or rotation.
38. Flow energy terms use a consistent control-volume convention.
39. Measurement provenance and calibration are retained for every observed quantity.
40. Uncertainty includes correlated errors where material to the balance.
41. Derived values retain equation, input versions and solver provenance.
42. Measured, inferred, fitted, reference and simulated values remain distinct.
43. Energy-flow graphs are task-scoped views, not a second canonical store.
44. Subsystem balances reconcile with the whole-system balance without double counting.
45. Model fidelity is justified by question, evidence, consequence and cost.
46. Residual diagnosis preserves competing explanations and unresolved causes.
47. Model updates invalidate dependent conclusions through AL-443.
48. Durable claims pass AL-413 governance before canonical promotion.
49. Experiments are designed under AL-429 and do not self-authorize execution.
50. Physical intervention remains subject to AL-417 authorization.
51. Simulation outputs do not become observations without provenance.
52. Claims identify operating envelope and applicability limitations.
53. Reference conditions and ambient/environment state are recorded.
54. Thermal storage models distinguish lumped and distributed assumptions.
55. Heat-exchanger metrics preserve stream states and bypass/loss assumptions.
56. Waste-heat recovery includes temperature grade and timing compatibility.
57. Energy quality is not inferred from energy quantity alone.
58. Every explanatory derivation is traceable to inputs and assumptions.
59. Contradictory observations are not discarded to preserve a preferred model.
60. Negative results and unmeasured pathways remain visible.
61. All 96 scenarios remain NOT_STARTED until actually executed.
62. No CI or GitHub Actions run is required or implied.

## 10 read-only projections

### IM452-P01 — Energy boundary and port map

Declared system boundary, subsystems, ports, environment and interval.

**Access:** read-only projection; no independent canonical persistence.

### IM452-P02 — Energy-store ledger

Typed stores, reference levels, state values and decomposition assumptions.

**Access:** read-only projection; no independent canonical persistence.

### IM452-P03 — Transfer-flow ledger

Heat/work/mass/electrical/radiative transfers, directions, rates and signs.

**Access:** read-only projection; no independent canonical persistence.

### IM452-P04 — First-law balance sheet

Accumulation, inflows, outflows, residual and uncertainty.

**Access:** read-only projection; no independent canonical persistence.

### IM452-P05 — Thermal-path network

Conduction, convection, radiation, contacts, fluid paths and interface assumptions.

**Access:** read-only projection; no independent canonical persistence.

### IM452-P06 — Entropy and exergy assessment

Entropy transfers/production, environment reference and exergy destruction.

**Access:** read-only projection; no independent canonical persistence.

### IM452-P07 — Conversion-chain map

Input-output chains, device boundaries, efficiency and loss categories.

**Access:** read-only projection; no independent canonical persistence.

### IM452-P08 — Measurement and uncertainty register

Sensors, calibration, sampling, covariance, epistemic status and lineage.

**Access:** read-only projection; no independent canonical persistence.

### IM452-P09 — Model applicability and discrepancy report

Assumptions, validity ranges, residual diagnoses and alternatives.

**Access:** read-only projection; no independent canonical persistence.

### IM452-P10 — Evidence and authorization trace

Sources, derivations, research status, AL-429 plans and AL-417 authorization state.

**Access:** read-only projection; no independent canonical persistence.

## Ownership rule

These projections are generated views over AL-423 canonical World Model and the existing provenance/governance owners. They must not become an independent energy database, duplicated component registry, or parallel simulation store.


## 10 read-only projections

### IM452-P01 — Energy boundary and port map

Declared system boundary, subsystems, ports, environment and interval.

**Access:** read-only projection; no independent canonical persistence.

### IM452-P02 — Energy-store ledger

Typed stores, reference levels, state values and decomposition assumptions.

**Access:** read-only projection; no independent canonical persistence.

### IM452-P03 — Transfer-flow ledger

Heat/work/mass/electrical/radiative transfers, directions, rates and signs.

**Access:** read-only projection; no independent canonical persistence.

### IM452-P04 — First-law balance sheet

Accumulation, inflows, outflows, residual and uncertainty.

**Access:** read-only projection; no independent canonical persistence.

### IM452-P05 — Thermal-path network

Conduction, convection, radiation, contacts, fluid paths and interface assumptions.

**Access:** read-only projection; no independent canonical persistence.

### IM452-P06 — Entropy and exergy assessment

Entropy transfers/production, environment reference and exergy destruction.

**Access:** read-only projection; no independent canonical persistence.

### IM452-P07 — Conversion-chain map

Input-output chains, device boundaries, efficiency and loss categories.

**Access:** read-only projection; no independent canonical persistence.

### IM452-P08 — Measurement and uncertainty register

Sensors, calibration, sampling, covariance, epistemic status and lineage.

**Access:** read-only projection; no independent canonical persistence.

### IM452-P09 — Model applicability and discrepancy report

Assumptions, validity ranges, residual diagnoses and alternatives.

**Access:** read-only projection; no independent canonical persistence.

### IM452-P10 — Evidence and authorization trace

Sources, derivations, research status, AL-429 plans and AL-417 authorization state.

**Access:** read-only projection; no independent canonical persistence.
