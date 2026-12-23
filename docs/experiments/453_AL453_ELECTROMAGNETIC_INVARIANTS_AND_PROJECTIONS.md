# AL-453 — Invariants and Read-Only Projections

## 63 invariants

1. Every electromagnetic model declares system boundary, sources, materials and observation region.
2. Charge, current and field quantities preserve spatial and temporal support.
3. Charge conservation is checked against charge accumulation and current divergence.
4. Conventional current direction is distinguished from charge-carrier drift.
5. Electric field and electric potential remain distinct typed quantities.
6. Magnetic field H and magnetic flux density B remain distinct typed quantities.
7. Electric displacement D and electric field E remain distinct typed quantities.
8. All field quantities preserve SI units and dimensional signatures.
9. Integral and differential Maxwell formulations remain physically consistent.
10. Gauss electric law includes the declared charge model and boundary.
11. Gauss magnetic law preserves magnetic-flux continuity.
12. Faraday law preserves loop orientation and induced-emf sign convention.
13. Ampere-Maxwell law preserves conduction and displacement-current terms.
14. Static assumptions are invalidated when time variation becomes material.
15. Electroquasistatic and magnetoquasistatic approximations declare validity conditions.
16. Material constitutive laws preserve source, frequency, temperature and field conditions.
17. Scalar isotropic linear material properties are never assumed without justification.
18. Anisotropic material response preserves tensor orientation and coordinate frame.
19. Dispersive material response preserves frequency dependence.
20. Nonlinear response preserves field-amplitude and hysteresis dependence.
21. Boundary conditions preserve surface charge/current and interface orientation.
22. Potential reference and gauge conditions are explicit where relevant.
23. Induced emf is not inferred from magnetic-field magnitude alone.
24. Lumped circuit reductions declare geometry and wavelength validity.
25. Transient and sinusoidal steady-state solutions are not conflated.
26. AC values preserve peak, RMS, phase and sign conventions.
27. Transmission-line reflection models preserve impedance and termination assumptions.
28. Near-field and far-field regimes remain distinct.
29. Radiated power preserves antenna geometry, polarization and environment.
30. Poynting flux and field-energy accounting preserve a consistent boundary.
31. Electromagnetic energy is not double counted with AL-452 circuit/system accounting.
32. Field-generated mechanical force/torque is handed to AL-450 with model assumptions.
33. Electromagnetic heating/losses preserve mechanism and operating conditions.
34. Conducted, capacitive, inductive and radiated interference remain distinguishable.
35. Shielding claims preserve frequency, aperture, seam, grounding and material limits.
36. Measurement records preserve probe loading, calibration, bandwidth and spatial sampling.
37. Numerical field models preserve mesh, solver, boundary truncation and convergence evidence.
38. Numerical convergence is not treated as physical validation.
39. Measured, inferred, fitted, reference and simulated field values remain distinct.
40. Uncertainty preserves instrument, sample, model and environmental contributions.
41. Model residuals remain visible and are not tuned away without evidence.
42. Field/material records reuse canonical AL-423 identity rather than a duplicate registry.
43. Material properties retain AL-451 sample, composition and process lineage.
44. Energy conversion and losses reconcile with AL-452 without duplicate stores.
45. Spatial and temporal field coordinates remain compatible with AL-449.
46. Scientific experiment design remains under AL-429.
47. Real-world energization and measurement require AL-417 authorization.
48. Durable knowledge promotion remains under AL-413 governance.
49. Contradictory field evidence triggers dependency-aware AL-443 revision.
50. Claims preserve model regime and applicability limits.
51. Radiation categories and exposure frameworks are not conflated.
52. Field simulation does not establish human exposure safety.
53. EMC compliance is not inferred from a qualitative model.
54. Alternative field models remain available when evidence is insufficient.
55. Negative results and detection limits are preserved.
56. Derived conclusions preserve equations, input versions and provenance.
57. Field explanations distinguish observation, inference and intervention.
58. All 96 scenarios remain NOT_STARTED until actually executed.
59. No CI or GitHub Actions run is required or implied.

## 10 read-only projections

### IM453-P01 — Source, charge and current map

Charge/current distributions, source identity, temporal support and continuity status.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM453-P02 — Electric-field and potential view

E field, scalar potential, references, boundaries and uncertainty.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM453-P03 — Magnetic-field and flux view

H/B fields, magnetic flux, sources, material response and coordinate frames.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM453-P04 — Maxwell constraint ledger

Integral/local laws, boundary conditions, residuals and regime assumptions.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM453-P05 — Material constitutive profile

Permittivity, permeability, conductivity, dispersion, anisotropy and sample lineage.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM453-P06 — Induction and coupled-circuit view

Flux changes, induced emf, circuit ports, transient state and parasitics.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM453-P07 — Wave propagation and radiation view

Frequency, wavelength, polarization, impedance, attenuation and near/far-field classification.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM453-P08 — Electromagnetic energy and loss ledger

Poynting flux, field storage, work, Joule/dielectric/hysteresis/radiation losses.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM453-P09 — Measurement and numerical validation report

Probes, calibration, bandwidth, mesh, solver, convergence, residual and uncertainty.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM453-P10 — Safety, provenance and governance trace

Research sources, model limits, AL-417 authorization and AL-413/443 state.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

## Ownership rule

These projections are task-scoped read-only views. They do not create a second canonical field graph, circuit registry, material database, measurement store or simulation engine.


## 10 read-only projections

### IM453-P01 — Source, charge and current map

Charge/current distributions, source identity, temporal support and continuity status.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM453-P02 — Electric-field and potential view

E field, scalar potential, references, boundaries and uncertainty.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM453-P03 — Magnetic-field and flux view

H/B fields, magnetic flux, sources, material response and coordinate frames.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM453-P04 — Maxwell constraint ledger

Integral/local laws, boundary conditions, residuals and regime assumptions.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM453-P05 — Material constitutive profile

Permittivity, permeability, conductivity, dispersion, anisotropy and sample lineage.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM453-P06 — Induction and coupled-circuit view

Flux changes, induced emf, circuit ports, transient state and parasitics.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM453-P07 — Wave propagation and radiation view

Frequency, wavelength, polarization, impedance, attenuation and near/far-field classification.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM453-P08 — Electromagnetic energy and loss ledger

Poynting flux, field storage, work, Joule/dielectric/hysteresis/radiation losses.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM453-P09 — Measurement and numerical validation report

Probes, calibration, bandwidth, mesh, solver, convergence, residual and uncertainty.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM453-P10 — Safety, provenance and governance trace

Research sources, model limits, AL-417 authorization and AL-413/443 state.

**Access:** read-only projection over canonical AL-423 and owner-managed records.
